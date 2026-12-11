<?php

namespace App\Services;

use App\Models\PushMessage;
use App\Models\PushSubscription;
use Illuminate\Database\Eloquent\Builder;
use RuntimeException;

/**
 * Sends Chrome push notifications (via Google's push service) to stored subscriptions.
 * Used by the admin panel (AdminPushController) and php artisan push:send.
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
     * @param  array{title:string, body:string, url?:string, tag?:?string}  $message
     * @return array{sent:int, removed:int, failed:int, errors:array<int,string>}
     */
    public function send(array $message, Builder $query, string $target = 'all', bool $log = true): array
    {
        if ($problem = self::problem()) {
            throw new RuntimeException($problem);
        }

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

        $payload = json_encode([
            'title' => $message['title'],
            'body' => $message['body'],
            'url' => ($message['url'] ?? '') ?: '/',
            'tag' => ($message['tag'] ?? null) ?: null,
            'icon' => config('webpush.icon'),
            'badge' => config('webpush.badge'),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $result = ['sent' => 0, 'removed' => 0, 'failed' => 0, 'errors' => []];

        $query->chunkById(500, function ($subs) use ($webPush, $payload, &$result) {
            $byEndpoint = [];
            foreach ($subs as $sub) {
                $byEndpoint[$sub->endpoint] = $sub;
                $webPush->queueNotification(
                    \Minishlink\WebPush\Subscription::create([
                        'endpoint' => $sub->endpoint,
                        'publicKey' => $sub->public_key,
                        'authToken' => $sub->auth_token,
                        'contentEncoding' => $sub->content_encoding,
                    ]),
                    $payload
                );
            }

            foreach ($webPush->flush() as $report) {
                $sub = $byEndpoint[$report->getEndpoint()] ?? null;
                if ($report->isSuccess()) {
                    $result['sent']++;
                    $sub?->forceFill(['last_sent_at' => now()])->save();
                } elseif ($report->isSubscriptionExpired()) {
                    // 404 / 410: notifications were turned off or the browser dropped the subscription
                    $result['removed']++;
                    $sub?->delete();
                } else {
                    $result['failed']++;
                    if (count($result['errors']) < 5) {
                        // Keep the push service host, hide the device's private endpoint path
                        $result['errors'][] = preg_replace('#(https?://[^/\s]+)/\S+#', '$1/…', (string) $report->getReason());
                    }
                }
            }
        });

        if ($log) {
            PushMessage::create([
                'title' => $message['title'],
                'body' => $message['body'],
                'url' => ($message['url'] ?? '') ?: '/',
                'target' => $target,
                'sent' => $result['sent'],
                'removed' => $result['removed'],
                'failed' => $result['failed'],
            ]);
        }

        return $result;
    }
}
