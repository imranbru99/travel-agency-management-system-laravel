<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('tams:check-alerts')->dailyAt('09:00')->timezone('Asia/Dhaka');
Schedule::command('tams:daily-owner-summary')->dailyAt('20:30')->timezone('Asia/Dhaka');
Schedule::command('backup:run --only-db')->dailyAt('02:30')->timezone('Asia/Dhaka');
Schedule::command('backup:clean')->weeklyOn(5, '03:00')->timezone('Asia/Dhaka');
