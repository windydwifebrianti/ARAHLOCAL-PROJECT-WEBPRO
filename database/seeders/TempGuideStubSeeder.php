<?php

namespace Database\Seeders;

use App\Models\GuideProfile;
use Illuminate\Database\Seeder;

/**
 * SEMENTARA — hanya agar Azma bisa menguji booking sebelum GuideSeeder Dina
 * di-merge. HAPUS file ini setelah GuideSeeder tersedia.
 *
 * Hanya berjalan jika tabel guide_profiles masih kosong, dan slug-nya sama
 * dengan data mock-data.js sehingga ID /booking/1..10 tetap cocok.
 */
class TempGuideStubSeeder extends Seeder
{
    public function run(): void
    {
        if (GuideProfile::query()->exists()) {
            $this->command?->info('guide_profiles sudah berisi data — seeder sementara dilewati.');

            return;
        }

        $guides = [
            ['I Wayan Sudarma', 'i-wayan-sudarma', 'Ubud', 'Bali', 'Ubud & Gianyar, Bali', 'male', 250000],
            ['Ni Kadek Ayu Lestari', 'ni-kadek-ayu-lestari', 'Denpasar', 'Bali', 'Denpasar & Sanur, Bali', 'female', 220000],
            ['Gede Ariantara', 'gede-ariantara', 'Kintamani', 'Bali', 'Mount Batur & Kintamani, Bali', 'male', 240000],
            ['Ketut Suweta', 'ketut-suweta', 'Nusa Penida', 'Bali', 'Nusa Penida & Lembongan, Bali', 'male', 280000],
            ['Putu Saraswati', 'putu-saraswati', 'Tampaksiring', 'Bali', 'Ubud & Tampaksiring, Bali', 'female', 230000],
            ['Made Sukadana', 'made-sukadana', 'Munduk', 'Bali', 'Munduk & Bali Utara', 'male', 210000],
            ['Bima Arya Prasetya', 'bima-arya-prasetya', 'Yogyakarta', 'DI Yogyakarta', 'Yogyakarta & Borobudur', 'male', 200000],
            ['Kapten Rizal Pratama', 'rizal-pratama', 'Labuan Bajo', 'Nusa Tenggara Timur', 'Labuan Bajo & Komodo, NTT', 'male', 320000],
            ['Siti Rahmawati', 'siti-rahmawati', 'Lombok', 'Nusa Tenggara Barat', 'Lombok & Gili, NTB', 'female', 195000],
            ['Naomi Sinaga', 'naomi-sinaga', 'Samosir', 'Sumatera Utara', 'Danau Toba & Samosir, Sumut', 'female', 185000],
        ];

        foreach ($guides as [$name, $slug, $city, $province, $region, $gender, $rate]) {
            GuideProfile::create([
                'display_name'        => $name,
                'slug'                => $slug,
                'headline'            => 'Pemandu lokal ' . $city,
                'main_province'       => $province,
                'main_city'           => $city,
                'region_label'        => $region,
                'gender'              => $gender,
                'short_bio'           => 'Data contoh sementara untuk pengujian booking.',
                'experience_years'    => 5,
                'hourly_rate'         => $rate,
                'currency'            => 'IDR',
                'verification_status' => 'verified',
                'is_featured'         => false,
                'is_active'           => true,
            ]);
        }
    }
}
