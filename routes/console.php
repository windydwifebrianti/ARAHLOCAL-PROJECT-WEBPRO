<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Lepas slot booking yang tidak dibayar & tandai tur yang sudah lewat sebagai selesai.
// Jalankan scheduler dengan:  php artisan schedule:work
Schedule::command('bookings:sync-status')->everyMinute()->withoutOverlapping();
