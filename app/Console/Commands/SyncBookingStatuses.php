<?php

namespace App\Console\Commands;

use App\Services\Booking\BookingService;
use Illuminate\Console\Command;

class SyncBookingStatuses extends Command
{
    protected $signature = 'bookings:sync-status';

    protected $description = 'Kedaluwarsakan booking yang belum dibayar dan tandai booking yang tur-nya sudah lewat sebagai selesai';

    public function handle(BookingService $bookings): int
    {
        $expired   = $bookings->expireStale();
        $completed = $bookings->completeFinished();

        $this->info("Booking kedaluwarsa: {$expired}");
        $this->info("Booking selesai: {$completed}");

        return self::SUCCESS;
    }
}
