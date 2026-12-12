<?php

namespace App\Services\Booking;

use App\Models\GuideProfile;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Menentukan zona waktu guide dari provinsi layanan utamanya.
 * (guide_profiles tidak punya kolom timezone.)
 */
final class TimezoneResolver
{
    private const WIT = ['papua', 'maluku'];

    private const WITA = [
        'bali', 'nusa tenggara', 'ntb', 'ntt',
        'kalimantan timur', 'kalimantan utara', 'kalimantan selatan',
        'sulawesi', 'gorontalo',
    ];

    public static function forProvince(?string $province): string
    {
        $name = mb_strtolower(trim((string) $province));

        if ($name !== '') {
            foreach (self::WIT as $needle) {
                if (str_contains($name, $needle)) {
                    return 'Asia/Jayapura';
                }
            }

            foreach (self::WITA as $needle) {
                if (str_contains($name, $needle)) {
                    return 'Asia/Makassar';
                }
            }
        }

        return 'Asia/Jakarta';
    }

    public static function forGuide(GuideProfile $guide): string
    {
        return self::forProvince($guide->main_province);
    }

    public static function label(string $timezone): string
    {
        return match ($timezone) {
            'Asia/Makassar' => 'WITA (UTC+8)',
            'Asia/Jayapura' => 'WIT (UTC+9)',
            default         => 'WIB (UTC+7)',
        };
    }

    public static function shortLabel(string $timezone): string
    {
        return explode(' ', self::label($timezone))[0];
    }

    /**
     * Ubah ke zona waktu aplikasi sebelum disimpan / dipakai di query.
     * (Eloquent menulis tanggal apa adanya tanpa konversi zona.)
     */
    public static function toApp(CarbonInterface $moment): Carbon
    {
        return Carbon::instance($moment)->setTimezone(config('app.timezone'));
    }
}
