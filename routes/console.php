<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduled push notifications (admin panel → "Schedule"). Needs the scheduler running:
// php artisan schedule:work (start-windows.bat starts it), or the cron line in PUSH_NOTIFICATIONS.md.
\Illuminate\Support\Facades\Schedule::command('push:dispatch-scheduled')->everyMinute()->withoutOverlapping(5);
