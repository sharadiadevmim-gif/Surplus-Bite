<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Feature 4: Automatic Food Listing Expiry Scheduler
// Runs every minute to continuously expire overdue food donations
Schedule::command('surplusbite:expire-listings')
    ->everyMinute()
    ->withoutOverlapping();
