<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\Booking\BookingNotifier;
use Illuminate\Console\Command;

/**
 * KHUSUS DEMO/PENGUJIAN: memaksa booking confirmed menjadi completed
 * tanpa menunggu jam tur lewat, agar fitur Review (Dina) bisa dicoba.
 */
class DemoCompleteBooking extends Command
{
    protected $signature = 'bookings:demo-complete {code : Kode booking, mis. ARH-261212-AB12C}';

    protected $description = '[DEMO] Paksa booking berstatus confirmed menjadi completed';

    public function handle(BookingNotifier $notifier): int
    {
        if (app()->environment('production')) {
            $this->error('Perintah ini dinonaktifkan di production.');

            return self::FAILURE;
        }

        $booking = Booking::query()->where('booking_code', $this->argument('code'))->first();

        if (! $booking) {
            $this->error('Booking tidak ditemukan.');

            return self::FAILURE;
        }

        if ($booking->status !== Booking::STATUS_CONFIRMED) {
            $this->error("Hanya booking berstatus confirmed yang bisa diselesaikan (status saat ini: {$booking->status}).");

            return self::FAILURE;
        }

        $booking->update([
            'status'       => Booking::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);

        $notifier->completed($booking);

        $this->info("Booking {$booking->booking_code} sekarang berstatus completed.");

        return self::SUCCESS;
    }
}
