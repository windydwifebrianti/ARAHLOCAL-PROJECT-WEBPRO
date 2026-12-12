<?php

namespace App\Support;

/** Label bahasa Indonesia untuk status booking & pembayaran (dipakai Blade + JSON). */
final class BookingLabels
{
    public static function status(string $status): string
    {
        return match ($status) {
            'pending'   => 'Menunggu Pembayaran',
            'confirmed' => 'Dikonfirmasi',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'expired'   => 'Kedaluwarsa',
            default     => ucfirst($status),
        };
    }

    /** Kelas CSS badge yang sudah ada di components.css. */
    public static function statusClass(string $status): string
    {
        return match ($status) {
            'pending'   => 'al-badge-status-pending',
            'confirmed' => 'al-badge-status-confirmed',
            'completed' => 'al-badge-status-completed',
            default     => 'al-badge-status-cancelled',
        };
    }

    public static function statusIcon(string $status): string
    {
        return match ($status) {
            'pending'   => 'bi-clock-history',
            'confirmed' => 'bi-check-circle-fill',
            'completed' => 'bi-patch-check-fill',
            default     => 'bi-x-circle-fill',
        };
    }

    public static function payment(string $status): string
    {
        return match ($status) {
            'unpaid'             => 'Belum dibayar',
            'pending'            => 'Menunggu pembayaran',
            'paid'               => 'Lunas',
            'failed'             => 'Gagal',
            'expired'            => 'Kedaluwarsa',
            'partially_refunded' => 'Refund sebagian',
            'refunded'           => 'Dana dikembalikan',
            'refund_pending'     => 'Refund diproses',
            default              => ucfirst($status),
        };
    }

    public static function method(string $method): string
    {
        return config("payment.methods.{$method}.label", ucfirst(str_replace('_', ' ', $method)));
    }

    public static function refund(string $status): string
    {
        return match ($status) {
            'pending'   => 'Diproses',
            'processed' => 'Berhasil dikembalikan',
            'failed'    => 'Gagal (perlu tindak lanjut)',
            default     => ucfirst($status),
        };
    }

    public static function money(int|float|string|null $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    /** Gambar pengganti (SVG base64) bila foto guide tidak ada / rusak. */
    public static function fallbackPhoto(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96">'
            . '<rect width="96" height="96" fill="#E3EDE6"/>'
            . '<circle cx="48" cy="38" r="16" fill="#9DB8A8"/>'
            . '<path d="M16 88c2-18 16-28 32-28s30 10 32 28z" fill="#9DB8A8"/></svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
