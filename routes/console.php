<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('temple:process-notification-campaigns')->everyMinute();
Schedule::command('temple:send-subscriber-digests --frequency=daily')->dailyAt('06:00');
Schedule::command('temple:send-subscriber-digests --frequency=weekly')->weeklyOn(1, '06:00');
Schedule::command('temple:send-subscriber-digests --frequency=monthly')->monthlyOn(1, '06:00');
