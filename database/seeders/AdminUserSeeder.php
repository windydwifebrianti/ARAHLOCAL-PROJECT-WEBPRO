<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Akun administrator. Aman dijalankan berulang (updateOrCreate).
 *   php artisan db:seed --class=AdminUserSeeder
 *
 * Password bawaan hanya untuk lokal — ganti lewat ADMIN_PASSWORD di .env.
 */
class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@arahlocal.id'],
            [
                'name'              => 'Dina Lusiyana',
                'password'          => Hash::make((string) env('ADMIN_PASSWORD', 'Arahlocal2026')),
                'role'              => 'admin',
                'account_status'    => 'active',
            ]
        );
    }
}
