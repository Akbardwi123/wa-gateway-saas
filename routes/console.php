<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Expire subscriptions that have passed their expiry date
Schedule::command('subscriptions:expire')->hourly();

// Reset monthly message usage counters
Schedule::command('subscriptions:reset-usage')->dailyAt('00:00');
