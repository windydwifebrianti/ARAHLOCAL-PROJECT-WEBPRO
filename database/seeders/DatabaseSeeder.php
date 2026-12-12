<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Urutan penting: profil guide dulu, baru akun demo (agar tertaut),
     * lalu jadwal mingguan setiap guide. Semua seeder aman dijalankan ulang.
     *
     *   php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        $this->call([
            TempGuideStubSeeder::class,   // 10 guide contoh (ID 1..10) — hapus bila GuideSeeder Dina sudah ada
            AdminUserSeeder::class,
            DemoUserSeeder::class,
            GuideAvailabilitySeeder::class,
        ]);
    }
}
