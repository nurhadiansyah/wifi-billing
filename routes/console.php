<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Run in-process via Artisan::call so shared hosting with proc_open/exec disabled (Hostinger) works reliably.
Schedule::call(function () {
    Artisan::call('billing:generate-daily');
})->name('billing:generate-daily')->dailyAt('08:00');
