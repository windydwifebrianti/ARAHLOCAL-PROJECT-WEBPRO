<?php

namespace Database\Seeders;

use App\Models\GuideProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun demo untuk pengujian login (sama dengan tombol "Akses Cepat Demo").
 * Aman dijalankan berulang.
 *
 *   traveler : raditya.pratama@email.com / Arahlocal2026
 *   guide    : wayan.ubud@arahlocal.id   / Arahlocal2026
 *
 * Jalankan SETELAH TempGuideStubSeeder agar akun guide tertaut ke profil
 * "I Wayan Sudarma" (ID 1) dan bisa dipesan lewat halaman booking.
 */
class DemoUserSeeder extends Seeder
{
    private const PASSWORD = 'Arahlocal2026';

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'raditya.pratama@email.com'],
            [
                'name'              => 'Raditya Pratama',
                'password'          => Hash::make(self::PASSWORD),
                'role'              => 'traveler',
                'account_status'    => 'active',
                'origin_city'       => 'Jakarta',
            ]
        );

        $guide = User::updateOrCreate(
            ['email' => 'wayan.ubud@arahlocal.id'],
            [
                'name'              => 'I Wayan Sudarma',
                'password'          => Hash::make(self::PASSWORD),
                'role'              => 'guide',
                'account_status'    => 'active',
                'origin_city'       => 'Ubud, Bali',
            ]
        );

        // Tautkan ke profil guide contoh bila belum dimiliki akun lain.
        GuideProfile::query()
            ->where('slug', 'i-wayan-sudarma')
            ->whereNull('user_id')
            ->update(['user_id' => $guide->id]);
    }
}
