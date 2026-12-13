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
        $this->call(GuideSeeder::class);

        // Akun demo memakai password yang tertulis di repo publik,
        // jadi TIDAK boleh dibuat di server production.
        if (app()->environment(['local', 'testing'])) {
            $this->call([
                AdminUserSeeder::class,
                DemoUserSeeder::class,
            ]);
        }

        $this->call(GuideAvailabilitySeeder::class);
    }
}
