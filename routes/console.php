<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();


Schedule::command('kkh:send-verification-reminder')
    ->dailyAt('09:00')
    ->timezone('Asia/Makassar')
    ->withoutOverlapping(15)
    ->appendOutputTo(storage_path('logs/kkh-reminder.log'));
