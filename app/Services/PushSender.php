<?php

namespace App\Services;

use App\Models\PushDelivery;
use App\Models\PushMessage;
use App\Models\PushSubscription;
use Illuminate\Database\Eloquent\Builder;
use RuntimeException;

/**
 * Sends Chrome push notifications (via Google's push service) to stored subscriptions.
 * Used by the admin panel, php artisan push:send and the scheduler (push:dispatch-scheduled).
 *
 * Every device gets a PushDelivery row: "accepted" when Google's push service took it,
 * then delivered_at / clicked_at when the device's service worker reports back (/push/receipt).
 */
class PushSender
{
    /** Why sending is not possible right now, or null when it is. */
    public static function problem(): ?string
    {
        if (! class_exists(\Minishlink\WebPush\WebPush::class)) {
            return 'The web-push library is not installed. Run: composer require minishlink/web-push';
        }
        if (! config('webpush.public_key') || ! config('webpush.private_key')) {
            return 'VAPID keys are missing. Run php artisan push:vapid and add the keys to .env.';
        }

        return null;
    }

    /**
     * Send a stored message to every device its target matches, and record the result.
     *
     * @return array{sent:int, removed:int, failed:int, errors:array<int,string>}
     */
    public function sendMessage(PushMessage $message): array
    {
        if ($problem = self::problem()) {
            $message->forceFill(['status' => 'failed', 'error' => $problem])->save();
            throw new RuntimeException($problem);
        }

        $message->forceFill(['status' => 'sending', 'sent_at' => now(), 'error' => null])->save();

        $payload = $message->payload();
        $options = [
            'TTL' => (int) $message->option('ttl', config('webpush.ttl')),
            'urgency' => in_array($message->option('urgency'), PushMessage::URGENCIES, true) ? $message->option('urgency') : 'normal',
        ];

        $result = ['sent' => 0, 'removed' => 0, 'failed' => 0, 'errors' => []];

        PushSubscription::forTarget($message->target)->chunkById(500, function ($subs) use ($message, $payload, $options, &$result) {
            $byEndpoint = [];
            foreach ($subs as $sub) {
                $byEndpoint[$sub->endpoint] = $sub;
            }

            foreach ($this->transmit($subs->all(), $payload, $options) as $endpoint => $outcome) {
                $sub = $byEndpoint[$endpoint] ?? null;
                if (! $sub) {
                    continue;
                }

                if ($outcome['ok']) {
                    $result['sent']++;
                    $status = 'accepted';
                    $sub->forceFill(['last_sent_at' => now()])->save();
                } elseif ($outcome['expired']) {
                    $result['removed']++;
                    $status = 'expired';
                } else {
                    $result['failed']++;
                    $status = 'failed';
                    if (count($result['errors']) < 5) {
                        $result['errors'][] = $outcome['reason'];
                    }
                }

                PushDelivery::updateOrCreate(
                    ['push_message_id' => $message->id, 'push_subscription_id' => $sub->id],
                    ['status' => $status, 'error' => $outcome['ok'] ? null : mb_substr($outcome['reason'], 0, 300)]
                );

                // 404 / 410: notifications were turned off or the browser dropped the subscription
                if ($status === 'expired') {
                    $sub->delete();
                }
            }
        });

        $nothing = $result['sent'] + $result['removed'] + $result['failed'] === 0;
        $message->forceFill([
            'status' => $result['sent'] > 0 ? 'sent' : 'failed',
            'sent' => $result['sent'],
            'removed' => $result['removed'],
            'failed' => $result['failed'],
            'error' => $result['sent'] > 0 ? null : ($nothing ? 'No devices matched this target.' : ($result['errors'][0] ?? 'Every device failed.')),
        ])->save();

        return $result;
    }

    /**
     * Older entry point (push:send before messages were stored first): saves the message, then sends it.
     *
     * @param  array{title:string, body:string, url?:string, tag?:?string}  $data
     */
    public function send(array $data, Builder $query, string $target = 'all', bool $log = true): array
    {
        $message = PushMessage::create([
            'title' => $data['title'],
            'body' => $data['body'],
            'url' => ($data['url'] ?? '') ?: '/',
            'target' => $target,
            'options' => array_filter(['tag' => $data['tag'] ?? null]),
            'status' => 'sending',
        ]);

        return $this->sendMessage($message);
    }

    /**
     * Hands the notifications to the push service.
     *
     * @param  PushSubscription[]  $subs
     * @return iterable<string, array{ok:bool, expired:bool, reason:string}>  keyed by endpoint
     */
    protected function transmit(array $subs, string $payload, array $options): iterable
    {
        $webPush = new \Minishlink\WebPush\WebPush([
            'VAPID' => [
                'subject' => config('webpush.subject'),
                'publicKey' => config('webpush.public_key'),
                'privateKey' => config('webpush.private_key'),
            ],
        ], ['TTL' => config('webpush.ttl'), 'urgency' => 'normal'], logger: app('log'));
        // With a logger the library logs its notices (such as "install GMP or BCMath")
        // instead of calling trigger_error(), which Laravel turns into a 500 error.
        $webPush->setReuseVAPIDHeaders(true);

        foreach ($subs as $sub) {
            $webPush->queueNotification(
                \Minishlink\WebPush\Subscription::create([
                    'endpoint' => $sub->endpoint,
                    'publicKey' => $sub->public_key,
                    'authToken' => $sub->auth_token,
                    'contentEncoding' => $sub->content_encoding,
                ]),
                $payload,
                $options
            );
        }

        foreach ($webPush->flush() as $report) {
            yield $report->getEndpoint() => [
                'ok' => $report->isSuccess(),
                'expired' => $report->isSubscriptionExpired(),
                // Keep the push service host, hide the device's private endpoint path
                'reason' => $report->isSuccess() ? '' : preg_replace('#(https?://[^/\s]+)/\S+#', '$1/…', (string) $report->getReason()),
            ];
        }
    }
}
