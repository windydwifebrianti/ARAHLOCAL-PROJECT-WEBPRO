<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GuideProfile;

class GuideSeeder extends Seeder
{
    public function run(): void
    {
        GuideProfile::updateOrCreate(
            ['slug' => 'i-wayan-sudarma'],
            [
                'display_name' => 'I Wayan Sudarma',
                'headline' => 'Naturalis Ubud',
                'main_province' => 'Bali',
                'main_city' => 'Ubud',
                'region_label' => 'Ubud & Gianyar, Bali',
                'gender' => 'male',
                'short_bio' => 'Pemandu wisata lokal yang mengenal budaya dan alam Bali.',
                'overview' => 'Berpengalaman mendampingi wisatawan menjelajahi budaya, alam, dan kehidupan lokal di Ubud dan sekitarnya.',
                'about_text' => 'Saya ingin memberikan pengalaman wisata yang berkesan dengan memperkenalkan budaya dan kearifan lokal Bali.',
                'experience_years' => 8,
                'hourly_rate' => 250000,
                'currency' => 'IDR',
                'verification_status' => 'verified',
                'is_featured' => true,
                'is_active' => true,
            ]
        );
    }
}
