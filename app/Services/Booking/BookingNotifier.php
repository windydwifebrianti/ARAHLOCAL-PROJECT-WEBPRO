<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Support\BookingLabels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Menulis notifikasi ke tabel user_notifications (milik fitur Notifikasi).
 * Kegagalan menulis notifikasi tidak boleh menggagalkan booking/pembayaran.
 */
class BookingNotifier
{
    public function created(Booking $booking): void
    {
        $this->send($booking, 'booking', 'Booking dibuat',
            "Booking {$booking->booking_code} dibuat. Selesaikan pembayaran sebelum batas waktu agar jadwal tidak dilepas.");
    }

    public function paid(Booking $booking): void
    {
        $this->send($booking, 'payment', 'Pembayaran berhasil',
            "Pembayaran {$booking->booking_code} sebesar " . BookingLabels::money($booking->total_amount) . ' diterima. Booking Anda dikonfirmasi.');
    }

    public function paymentFailed(Booking $booking): void
    {
        $this->send($booking, 'payment', 'Pembayaran gagal',
            "Pembayaran untuk {$booking->booking_code} belum berhasil. Coba lagi dengan metode lain sebelum waktu habis.");
    }

    public function expired(Booking $booking): void
    {
        $this->send($booking, 'booking', 'Booking kedaluwarsa',
            "Batas waktu pembayaran {$booking->booking_code} habis, jadwal dilepas kembali.");
    }

    public function cancelled(Booking $booking, string $note = ''): void
    {
        $this->send($booking, 'booking', 'Booking dibatalkan',
            trim("Booking {$booking->booking_code} dibatalkan. {$note}"));
    }

    public function refunded(Booking $booking, int $amount, int $percent): void
    {
        $this->send($booking, 'refund', 'Refund diproses',
            'Refund ' . BookingLabels::money($amount) . " ({$percent}%) untuk {$booking->booking_code} telah diproses.");
    }

    public function completed(Booking $booking): void
    {
        $this->send($booking, 'booking', 'Tur selesai',
            "Tur {$booking->booking_code} telah selesai. Bagikan pengalaman Anda lewat rating & ulasan.");
    }

    /**
     * Menulis langsung ke tabel user_notifications lewat query builder, sehingga
     * tetap jalan walau model Notification belum punya $fillable (belum di-merge)
     * dan DIAM-DIAM dilewati bila tabelnya belum ada.
     */
    private function send(Booking $booking, string $type, string $title, string $message): void
    {
        try {
            if (! $this->tableExists()) {
                return;
            }

            $now = now();

            DB::table('user_notifications')->insert([
                'user_id'    => $booking->traveler_id,
                'title'      => $title,
                'message'    => $message,
                'type'       => $type,
                'action_url' => '/bookings/' . $booking->booking_code,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function tableExists(): bool
    {
        static $exists = null;

        return $exists ??= Schema::hasTable('user_notifications');
    }
}
