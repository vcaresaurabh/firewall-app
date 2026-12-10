<?php

namespace App\Console\Commands;

use App\Models\PushSubscription;
use Illuminate\Console\Command;

/**
 * Sends a Chrome push notification to every subscribed browser (or one subscription with --id).
 *
 *   php artisan push:send "Title" "Message" --url=/dashboard
 *
 * Requires: composer require minishlink/web-push
 */
class PushSend extends Command
{
    protected $signature = 'push:send
        {title : Notification title}
        {body : Notification text}
        {--url=/ : Page opened when the notification is clicked}
        {--tag= : Notifications with the same tag replace each other}
        {--id= : Send only to this push_subscriptions id}';

    protected $description = 'Send a Chrome push notification to subscribed browsers';

    public function handle(): int
    {
        if (! class_exists(\Minishlink\WebPush\WebPush::class)) {
            $this->error('The web-push library is not installed. Run: composer require minishlink/web-push');

            return self::FAILURE;
        }

        $public = config('webpush.public_key');
        $private = config('webpush.private_key');
        if (! $public || ! $private) {
            $this->error('VAPID keys are missing. Run php artisan push:vapid and add the keys to .env.');

            return self::FAILURE;
        }

        $webPush = new \Minishlink\WebPush\WebPush([
            'VAPID' => [
                'subject' => config('webpush.subject'),
                'publicKey' => $public,
                'privateKey' => $private,
            ],
        ], ['TTL' => config('webpush.ttl'), 'urgency' => 'normal']);
        $webPush->setReuseVAPIDHeaders(true);

        $payload = json_encode([
            'title' => $this->argument('title'),
            'body' => $this->argument('body'),
            'url' => $this->option('url') ?: '/',
            'tag' => $this->option('tag') ?: null,
            'icon' => config('webpush.icon'),
            'badge' => config('webpush.badge'),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $query = PushSubscription::query();
        if ($this->option('id')) {
            $query->whereKey($this->option('id'));
        }

        $sent = 0;
        $removed = 0;
        $failed = 0;

        $query->chunkById(500, function ($subs) use ($webPush, $payload, &$sent, &$removed, &$failed) {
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
                    $sent++;
                    $sub?->forceFill(['last_sent_at' => now()])->save();
                } elseif ($report->isSubscriptionExpired()) {
                    // 404 / 410: the user turned notifications off or the browser dropped the subscription
                    $removed++;
                    $sub?->delete();
                } else {
                    $failed++;
                    $this->warn('Failed: '.$report->getReason());
                }
            }
        });

        $this->info("Sent: {$sent}  Expired and removed: {$removed}  Failed: {$failed}");

        return $failed > 0 && $sent === 0 ? self::FAILURE : self::SUCCESS;
    }
}
