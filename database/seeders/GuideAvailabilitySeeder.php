<?php

namespace Database\Seeders;

use App\Models\GuideAvailability;
use App\Models\GuideProfile;
use App\Models\GuideScheduleException;
use Illuminate\Database\Seeder;

/**
 * Jam layanan mingguan untuk SETIAP guide yang sudah ada di guide_profiles.
 * Aman dijalankan berulang (guide yang sudah punya jadwal dilewati).
 *
 * Jalankan SETELAH GuideSeeder milik Dina:
 *   php artisan db:seed --class=GuideAvailabilitySeeder
 */
class GuideAvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (GuideProfile::query()->get() as $guide) {
            if (GuideAvailability::query()->where('guide_id', $guide->id)->exists()) {
                continue;
            }

            // 0 = Minggu ... 6 = Sabtu. Senin-Sabtu 07:00-19:00, Minggu 08:00-17:00.
            foreach (range(0, 6) as $day) {
                GuideAvailability::create([
                    'guide_id'    => $guide->id,
                    'day_of_week' => $day,
                    'start_time'  => $day === 0 ? '08:00' : '07:00',
                    'end_time'    => $day === 0 ? '17:00' : '19:00',
                    'is_active'   => true,
                ]);
            }

            // Contoh pengecualian: libur 5 hari lagi (hanya untuk demo).
            GuideScheduleException::create([
                'guide_id'       => $guide->id,
                'exception_date' => now()->addDays(5)->toDateString(),
                'is_available'   => false,
                'reason'         => 'Upacara adat / libur (contoh data)',
            ]);
        }
    }
}
