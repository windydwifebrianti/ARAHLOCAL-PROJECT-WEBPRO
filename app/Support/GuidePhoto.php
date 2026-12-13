<?php

namespace App\Support;

use App\Models\GuideProfile;

/**
 * Menentukan URL foto guide untuk halaman booking.
 *
 * Tabel guide_profiles belum punya kolom foto (galeri dikerjakan Dina),
 * sehingga class ini:
 *   1. memakai kolom photo_path / photo_url bila nanti ditambahkan Dina,
 *   2. mencocokkan nama file public/images/guides/guide-<nama>.jpg dari slug,
 *   3. terakhir memakai logo ARAHLOCAL.
 */
final class GuidePhoto
{
    public static function url(GuideProfile $guide): string
    {
        $attributes = $guide->getAttributes();

        foreach (['photo_url', 'photo_path'] as $column) {
            if (! empty($attributes[$column])) {
                $value = (string) $attributes[$column];

                return str_starts_with($value, 'http') || str_starts_with($value, '/')
                    ? $value
                    : asset($value);
            }
        }

        if ($guide->photo_url) {
            return $guide->photo_url;
        }

        foreach (explode('-', (string) $guide->slug) as $token) {
            $file = public_path("images/guides/guide-{$token}.jpg");

            // File < 512 byte dianggap placeholder rusak, bukan foto asli.
            if ($token !== '' && is_file($file) && filesize($file) > 512) {
                return asset("images/guides/guide-{$token}.jpg");
            }
        }

        return BookingLabels::fallbackPhoto();
    }
}
