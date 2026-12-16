<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('temple:process-notification-campaigns')
    ->everyMinute()
    ->withoutOverlapping();

Schedule::command('temple:send-subscriber-digests --frequency=daily')
    ->dailyAt('05:00')
    ->timezone(config('app.timezone', 'Asia/Ho_Chi_Minh'))
    ->withoutOverlapping();

Schedule::command('temple:send-subscriber-digests --frequency=weekly')
    ->weeklyOn(1, '05:00')
    ->timezone(config('app.timezone', 'Asia/Ho_Chi_Minh'))
    ->withoutOverlapping();

Schedule::command('temple:send-subscriber-digests --frequency=monthly')
    ->monthlyOn(1, '05:00')
    ->timezone(config('app.timezone', 'Asia/Ho_Chi_Minh'))
    ->withoutOverlapping();
