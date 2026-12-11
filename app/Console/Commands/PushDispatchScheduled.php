<?php

namespace App\Console\Commands;

use App\Models\PushMessage;
use App\Services\PushSender;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Sends scheduled notifications that are due. Runs every minute through Laravel's scheduler
 * (routes/console.php): php artisan schedule:work locally, or a cron line on the server:
 *
 *   * * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
 */
class PushDispatchScheduled extends Command
{
    protected $signature = 'push:dispatch-scheduled';

    protected $description = 'Send scheduled push notifications that are due';

    public function handle(PushSender $sender): int
    {
        // Lets the admin panel show whether the scheduler is running
        Cache::put('push.scheduler_seen', now()->getTimestamp(), now()->addDay());

        $due = PushMessage::where('status', 'scheduled')
            ->where('scheduled_at', '<=', now())
            ->orderBy('scheduled_at')
            ->limit(50)
            ->get();

        foreach ($due as $message) {
            // Claim it first, so two scheduler runs can never send the same notification twice
            $claimed = PushMessage::whereKey($message->id)->where('status', 'scheduled')->update(['status' => 'sending']);
            if (! $claimed) {
                continue;
            }

            try {
                $r = $sender->sendMessage($message->fresh());
                $this->info("#{$message->id} \"{$message->title}\": sent {$r['sent']}, removed {$r['removed']}, failed {$r['failed']}");
            } catch (Throwable $e) {
                $message->forceFill(['status' => 'failed', 'error' => mb_substr($e->getMessage(), 0, 500)])->save();
                report($e);
                $this->error("#{$message->id}: ".$e->getMessage());
            }
        }

        return self::SUCCESS;
    }
}
