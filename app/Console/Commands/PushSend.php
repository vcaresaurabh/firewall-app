<?php

namespace App\Console\Commands;

use App\Models\PushSubscription;
use App\Services\PushSender;
use Illuminate\Console\Command;

/**
 * Sends a Chrome push notification from the command line. The admin panel (/admin/push) does the same.
 *
 *   php artisan push:send "Title" "Message" --url=/dashboard --target=mobile
 */
class PushSend extends Command
{
    protected $signature = 'push:send
        {title : Notification title}
        {body : Notification text}
        {--url=/ : Page opened when the notification is clicked}
        {--tag= : Notifications with the same tag replace each other}
        {--target=all : all | mobile | desktop | installed | device:<id>}';

    protected $description = 'Send a Chrome push notification to subscribed browsers';

    public function handle(PushSender $sender): int
    {
        if ($problem = PushSender::problem()) {
            $this->error($problem);

            return self::FAILURE;
        }

        $target = (string) $this->option('target');
        $result = $sender->send([
            'title' => (string) $this->argument('title'),
            'body' => (string) $this->argument('body'),
            'url' => (string) $this->option('url'),
            'tag' => $this->option('tag'),
        ], PushSubscription::forTarget($target), $target);

        foreach ($result['errors'] as $error) {
            $this->warn('Failed: '.$error);
        }
        $this->info("Sent: {$result['sent']}  Expired and removed: {$result['removed']}  Failed: {$result['failed']}");

        return $result['failed'] > 0 && $result['sent'] === 0 ? self::FAILURE : self::SUCCESS;
    }
}
