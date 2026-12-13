<?php

namespace Database\Seeders;

use App\Models\GuideProfile;
use App\Models\Review;
use Illuminate\Database\Seeder;

/**
 * Data Tour Guide dimasukkan lewat Seeder (Guide tidak punya akun login).
 * Aman dijalankan berulang: guide memakai updateOrCreate berdasarkan slug,
 * ulasan contoh (is_seeded_sample = true) dihapus lalu dibuat ulang.
 *
 * Jalankan: php artisan db:seed --class=GuideSeeder
 */
class GuideSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->guides() as $data) {
            GuideProfile::updateOrCreate(['slug' => $data['slug']], $data);
        }

        Review::where('is_seeded_sample', true)->delete();

        $guideIds = GuideProfile::pluck('id', 'slug');

        foreach ($this->reviews() as $review) {
            $slug = $review['guide_slug'];
            unset($review['guide_slug']);

            if (! isset($guideIds[$slug])) {
                continue;
            }

            Review::create($review + [
                'guide_id' => $guideIds[$slug],
                'is_seeded_sample' => true,
                'moderation_status' => 'published',
            ]);
        }
    }

    private function guides(): array
    {
        return [
            [
                'slug' => 'i-wayan-sudarma',
                'display_name' => 'I Wayan Sudarma',
                'headline' => 'Naturalis & Budayawan Lokal Ubud',
                'main_province' => 'Bali',
                'main_city' => 'Ubud',
                'region_label' => 'Ubud & Gianyar, Bali',
                'gender' => 'male',
                'short_bio' => 'Tetua adat & kurator konservasi Subak. Mendampingi ritual penyucian Melukat, jelajah sawah organik, dan kuliner rumah tradisional.',
                'overview' => 'Om Swastyastu, saya Wayan. Lahir dan besar di jantung Gianyar, hanya beberapa langkah dari perbukitan Campuhan tempat kakek saya merawat sistem irigasi tradisional Subak. Memandu bukan sekadar profesi bagi saya, melainkan tanggung jawab budaya untuk menjembatani wisatawan agar mengenal kehidupan Bali yang sesungguhnya tanpa terburu-buru.',
                'about_text' => '“Di Ubud, Anda bukan sekadar turis; Anda adalah tamu pura, keluarga kami, dan mitra menjaga kelestarian alam Bali.”',
                'experience_years' => 8,
                'hourly_rate' => 250000,
                'currency' => 'IDR',
                'verification_status' => 'verified',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'ni-kadek-ayu-lestari',
                'display_name' => 'Ni Kadek Ayu Lestari',
                'headline' => 'Sejarawan Kuliner & Herbalis Jamu',
                'main_province' => 'Bali',
                'main_city' => 'Denpasar',
                'region_label' => 'Denpasar & Sanur, Bali',
                'gender' => 'female',
                'short_bio' => 'Peneliti kuliner pusaka dan herbalis jamu tradisional. Mengajak wisatawan menjelajahi pasar subuh dan dapur autentik Sanur.',
                'overview' => 'Saya Kadek Ayu, pecinta gastronomi tradisional Nusantara. Bersama saya, Anda akan mencicipi jajanan pasar langka, belajar meracik jamu loloh khas Bali, serta bertemu langsung dengan para ibu perajin kuliner di Denpasar dan Sanur.',
                'about_text' => '“Rasa dan cerita rempah di pasar pagi adalah jendela terbaik untuk mengenal kehangatan masyarakat Bali.”',
                'experience_years' => 6,
                'hourly_rate' => 220000,
                'currency' => 'IDR',
                'verification_status' => 'verified',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'gede-ariantara',
                'display_name' => 'Gede Ariantara',
                'headline' => 'Pemandu Gunung Bersertifikat APGI',
                'main_province' => 'Bali',
                'main_city' => 'Kintamani',
                'region_label' => 'Mount Batur & Kintamani, Bali',
                'gender' => 'male',
                'short_bio' => 'Pemandu gunung bersertifikat APGI dan ahli geologi kaldera Batur. Telah memandu lebih dari 300 pendakian sunrise dengan standar keselamatan tinggi.',
                'overview' => 'Saya Gede Ariantara, pemandu pendakian profesional asal Kintamani. Saya mengutamakan ritme berjalan yang nyaman untuk pemula maupun pendaki berpengalaman, memilih jalur tenang bebas keramaian untuk momen matahari terbit terbaik.',
                'about_text' => '“Setiap jalur pendakian memiliki cerita geologi dan keindahan alam yang layak dinikmati dengan aman.”',
                'experience_years' => 9,
                'hourly_rate' => 240000,
                'currency' => 'IDR',
                'verification_status' => 'verified',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'ketut-suweta',
                'display_name' => 'Ketut Suweta',
                'headline' => 'Pemandu Bahari & Penyelam PADI',
                'main_province' => 'Bali',
                'main_city' => 'Nusa Penida',
                'region_label' => 'Nusa Penida & Lembongan, Bali',
                'gender' => 'male',
                'short_bio' => 'Pelaut lokal dan pelindung kawasan Pari Manta. Menguasai arus Selat Lombok dan titik snorkeling paling jernih di Nusa Penida.',
                'overview' => 'Besar di pesisir Nusa Penida membuat saya hafal kondisi pasang surut dan lokasi terbaik bertemu pari manta secara etis tanpa mengganggu habitatnya.',
                'about_text' => '“Laut adalah rumah bersama; mari menjelajahi keindahan terumbu karang Nusa Penida dengan tetap menjaganya.”',
                'experience_years' => 7,
                'hourly_rate' => 280000,
                'currency' => 'IDR',
                'verification_status' => 'verified',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'putu-saraswati',
                'display_name' => 'Putu Saraswati',
                'headline' => 'Pemandu Pura Sakral & Tenun Alami',
                'main_province' => 'Bali',
                'main_city' => 'Tampaksiring',
                'region_label' => 'Ubud & Tampaksiring, Bali',
                'gender' => 'female',
                'short_bio' => 'Penuntun situs sakral Tampaksiring dan pelestari tenun pewarna alami. Mengajak wisatawan mengenal arsitektur pura dan komunitas perajin.',
                'overview' => 'Saya berbagi kisah sejarah pura kuno abad ke-11 di lembah Sungai Pakerisan serta mempertemukan Anda langsung dengan kelompok penenun tradisional.',
                'about_text' => '“Tradisi hidup melalui tangan para perajin yang merawat warisan leluhur dengan penuh ketulusan.”',
                'experience_years' => 6,
                'hourly_rate' => 230000,
                'currency' => 'IDR',
                'verification_status' => 'verified',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'made-sukadana',
                'display_name' => 'Made Sukadana',
                'headline' => 'Botanis Hutan Hujan & Ekowisata',
                'main_province' => 'Bali',
                'main_city' => 'Munduk',
                'region_label' => 'Munduk & Bali Utara',
                'gender' => 'male',
                'short_bio' => 'Pemandu hutan hujan Munduk & pemerhati burung endemik. Membuka jalur trekking air terjun tersembunyi dan kebun cengkeh organik.',
                'overview' => 'Selama lebih dari 11 tahun saya mendampingi peneliti alam, fotografer satwa, dan keluarga menikmati kesejukan dataran tinggi Bali Utara.',
                'about_text' => '“Hutan hujan Munduk menyimpan harmoni flora dan suara alam yang menenangkan jiwa.”',
                'experience_years' => 11,
                'hourly_rate' => 210000,
                'currency' => 'IDR',
                'verification_status' => 'verified',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'bima-arya-prasetya',
                'display_name' => 'Bima Arya Prasetya',
                'headline' => 'Pemandu Cagar Budaya & Sejarah Jawa',
                'main_province' => 'DI Yogyakarta',
                'main_city' => 'Yogyakarta',
                'region_label' => 'Yogyakarta & Borobudur',
                'gender' => 'male',
                'short_bio' => 'Lulusan Arkeologi UGM & pemandu resmi HPI DIY. Menghidupkan kisah relief Borobudur, Keraton Yogyakarta, hingga workshop batik tulis.',
                'overview' => 'Halo, saya Bima! Sebagai warga asli Yogyakarta dengan latar belakang arkeologi, saya senang mengajak wisatawan lokal maupun mancanegara menyelami sejarah Mataram, kerajinan perak Kotagede, dan kuliner angkringan autentik.',
                'about_text' => '“Setiap pahatan batu di Borobudur dan sudut lorong Kotagede menyimpan kisah peradaban Jawa yang memukau.”',
                'experience_years' => 7,
                'hourly_rate' => 200000,
                'currency' => 'IDR',
                'verification_status' => 'verified',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'rizal-pratama',
                'display_name' => 'Kapten Rizal Pratama',
                'headline' => 'Pemandu Ekspedisi Bahari Komodo',
                'main_province' => 'Nusa Tenggara Timur',
                'main_city' => 'Labuan Bajo',
                'region_label' => 'Labuan Bajo & Komodo, NTT',
                'gender' => 'male',
                'short_bio' => 'Kapten lokal & pemandu ekspedisi Labuan Bajo berpengalaman 10 tahun. Ahli navigasi Pulau Padar, Pink Beach, dan spot pari manta.',
                'overview' => 'Saya Rizal, lahir di Flores dan besar bersama kapal phinisi. Saya membantu keluarga, pasangan, dan solo traveler merancang rute pulau di Taman Nasional Komodo dengan jadwal ideal menghindari keramaian.',
                'about_text' => '“Perairan Komodo adalah permata timur Indonesia—keselamatan keluarga dan pengalaman otentik selalu jadi prioritas.”',
                'experience_years' => 10,
                'hourly_rate' => 320000,
                'currency' => 'IDR',
                'verification_status' => 'verified',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'siti-rahmawati',
                'display_name' => 'Siti Rahmawati',
                'headline' => 'Pemandu Budaya Sasak & Ekowisata Lombok',
                'main_province' => 'Nusa Tenggara Barat',
                'main_city' => 'Lombok',
                'region_label' => 'Lombok & Gili, NTB',
                'gender' => 'female',
                'short_bio' => 'Pemandu ramah asal Lombok yang mengkhususkan diri pada wisata desa adat Sasak, tenun songket, air terjun Senaru, dan pantai selatan.',
                'overview' => 'Saya Siti, siap mendampingi perjalanan solo traveler perempuan, keluarga, maupun rombongan kecil menjelajahi sisi hangat dan autentik Pulau Lombok.',
                'about_text' => '“Lombok memadukan keramahan budaya Sasak dengan keindahan pantai dan perbukitan hijau yang masih alami.”',
                'experience_years' => 5,
                'hourly_rate' => 195000,
                'currency' => 'IDR',
                'verification_status' => 'verified',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'slug' => 'naomi-sinaga',
                'display_name' => 'Naomi Sinaga',
                'headline' => 'Penutur Budaya Batak & Danau Toba',
                'main_province' => 'Sumatera Utara',
                'main_city' => 'Samosir',
                'region_label' => 'Danau Toba & Samosir, Sumut',
                'gender' => 'female',
                'short_bio' => 'Pemandu lokal Pulau Samosir yang antusias memperkenalkan tradisi Batak, sejarah kaldera Toba, kopi Sidikalang, dan Bukit Holbung.',
                'overview' => 'Horas! Saya Naomi Sinaga. Mari menikmati ketenangan Danau Toba, berkunjung ke kampung adat Ambarita, dan mencicipi kopi dataran tinggi bersama warga lokal.',
                'about_text' => '“Horas! Di tepian Danau Toba, setiap tenunan ulos dan perbukitan hijau bercerita tentang persaudaraan.”',
                'experience_years' => 4,
                'hourly_rate' => 185000,
                'currency' => 'IDR',
                'verification_status' => 'pending',
                'is_featured' => false,
                'is_active' => true,
            ],
        ];
    }

    private function reviews(): array
    {
        return array_merge($this->handwrittenReviews(), $this->generatedReviews());
    }

    /** Ulasan tulisan tangan (4 dari data mock proposal + beberapa contoh tambahan). */
    private function handwrittenReviews(): array
    {
        return [
            [
                'guide_slug' => 'i-wayan-sudarma',
                'reviewer_name' => 'Sarah Mitchell',
                'reviewer_location' => 'Australia',
                'tour_title' => 'Ritual Melukat',
                'rating' => 5,
                'review_text' => 'Wayan sangat luar biasa! Alih-alih membawa kami ke tempat wisata yang penuh sesak, beliau mengajak ke mata air suci tersembunyi dan menjelaskan setiap filosofi budaya Bali dengan penuh kehangatan.',
                'traveled_at' => '2026-11-15',
                'guide_response' => 'Matur suksma Sarah! Senang sekali bisa berbagi cerita Subak dan pura desa kami bersama keluarga Anda.',
                'guide_response_at' => '2026-11-15 12:00:00',
            ],
            [
                'guide_slug' => 'i-wayan-sudarma',
                'reviewer_name' => 'Lucas Becker',
                'reviewer_location' => 'Jerman',
                'tour_title' => 'Subak & Hutan',
                'rating' => 5,
                'review_text' => 'Pengetahuan Wayan tentang ekologi irigasi tradisional Subak dan tanaman obat lokal benar-benar mengesankan. Bahasa Inggrisnya sangat lancar dan mudah dipahami.',
                'traveled_at' => '2026-10-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'i-wayan-sudarma',
                'reviewer_name' => 'Rian & Annisa',
                'reviewer_location' => 'Indonesia',
                'tour_title' => 'Tur Keluarga',
                'rating' => 5,
                'review_text' => 'Luar biasa ramah! Bli Wayan memperlakukan kami seperti keluarga sendiri. Anak-anak senang sekali belajar memetik buah kakao langsung di kebun.',
                'traveled_at' => '2026-10-15',
                'guide_response' => 'Terima kasih banyak Mas Rian dan Mbak Annisa, sampai jumpa lagi di Ubud!',
                'guide_response_at' => '2026-10-15 12:00:00',
            ],
            [
                'guide_slug' => 'bima-arya-prasetya',
                'reviewer_name' => 'Raditya Pratama',
                'reviewer_location' => 'Indonesia',
                'tour_title' => 'Cagar Budaya',
                'rating' => 5,
                'review_text' => 'Sebagai wisatawan lokal, saya takjub betapa dalamnya pengetahuan Mas Bima tentang sejarah relief Candi Borobudur. Pengalaman yang sangat edukatif!',
                'traveled_at' => '2026-11-15',
                'guide_response' => 'Matur nuwun Mas Raditya! Senang sekali bisa menemani eksplorasi sejarah di Yogyakarta.',
                'guide_response_at' => '2026-11-15 12:00:00',
            ],
            [
                'guide_slug' => 'ni-kadek-ayu-lestari',
                'reviewer_name' => 'Emma Laurent',
                'reviewer_location' => 'Prancis',
                'tour_title' => 'Pasar & Kuliner',
                'rating' => 5,
                'review_text' => 'Tur pasar tradisional bersama Kadek sangat seru. Ia menjelaskan setiap rempah dan mengajari kami membuat jamu.',
                'traveled_at' => '2026-11-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'ni-kadek-ayu-lestari',
                'reviewer_name' => 'Hendra Wijaya',
                'reviewer_location' => 'Indonesia',
                'tour_title' => 'Kuliner Denpasar',
                'rating' => 4,
                'review_text' => 'Rekomendasi warungnya enak-enak dan harganya jujur. Jadwal sedikit molor tapi masih nyaman.',
                'traveled_at' => '2026-10-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'gede-ariantara',
                'reviewer_name' => 'Jonas Weber',
                'reviewer_location' => 'Jerman',
                'tour_title' => 'Sunrise Batur',
                'rating' => 5,
                'review_text' => 'Pendakian Gunung Batur terasa aman karena Gede sangat paham medan dan cuaca. Foto-fotonya juga bagus.',
                'traveled_at' => '2026-11-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'gede-ariantara',
                'reviewer_name' => 'Mika Tanaka',
                'reviewer_location' => 'Jepang',
                'tour_title' => 'Kaldera Batur',
                'rating' => 5,
                'review_text' => 'Penjelasan geologi kaldera sangat menarik dan mudah dipahami, bahkan untuk pemula.',
                'traveled_at' => '2026-10-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'ketut-suweta',
                'reviewer_name' => 'Olivia Grant',
                'reviewer_location' => 'Inggris',
                'tour_title' => 'Snorkeling Penida',
                'rating' => 5,
                'review_text' => 'Melihat manta ray bersama Ketut adalah pengalaman terbaik. Ia selalu memperhatikan keselamatan kami.',
                'traveled_at' => '2026-11-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'ketut-suweta',
                'reviewer_name' => 'Dimas Aryanto',
                'reviewer_location' => 'Indonesia',
                'tour_title' => 'Pantai Nusa Penida',
                'rating' => 4,
                'review_text' => 'Rute pantai dan gua lautnya indah. Sebaiknya berangkat pagi agar tidak terlalu ramai.',
                'traveled_at' => '2026-09-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'putu-saraswati',
                'reviewer_name' => 'Anouk de Vries',
                'reviewer_location' => 'Belanda',
                'tour_title' => 'Tampaksiring',
                'rating' => 5,
                'review_text' => 'Putu bercerita tentang tradisi pura dengan sangat hangat. Kami belajar banyak tentang upacara adat.',
                'traveled_at' => '2026-11-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'putu-saraswati',
                'reviewer_name' => 'Nadia Putri',
                'reviewer_location' => 'Indonesia',
                'tour_title' => 'Seni & Kerajinan',
                'rating' => 5,
                'review_text' => 'Kunjungan ke pengrajin ukir sangat edukatif. Terima kasih Bu Putu!',
                'traveled_at' => '2026-10-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'made-sukadana',
                'reviewer_name' => 'Peter Collins',
                'reviewer_location' => 'Australia',
                'tour_title' => 'Munduk Trekking',
                'rating' => 4,
                'review_text' => 'Trekking air terjun di Munduk sangat asri. Made ramah dan tahu banyak tentang tanaman lokal.',
                'traveled_at' => '2026-11-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'made-sukadana',
                'reviewer_name' => 'Sari Anjani',
                'reviewer_location' => 'Indonesia',
                'tour_title' => 'Birdwatching',
                'rating' => 5,
                'review_text' => 'Kami melihat banyak burung endemik berkat mata jeli Made. Sangat direkomendasikan untuk pecinta alam.',
                'traveled_at' => '2026-10-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'bima-arya-prasetya',
                'reviewer_name' => 'Yuki Nakamura',
                'reviewer_location' => 'Jepang',
                'tour_title' => 'Borobudur Sunrise',
                'rating' => 5,
                'review_text' => 'Penjelasan Bima tentang relief Borobudur sangat detail dan bahasa Jepangnya cukup baik.',
                'traveled_at' => '2026-10-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'rizal-pratama',
                'reviewer_name' => 'Carlos Mendez',
                'reviewer_location' => 'Spanyol',
                'tour_title' => 'Komodo Expedition',
                'rating' => 5,
                'review_text' => 'Kapten Rizal membawa kami melihat komodo dan manta ray dengan aman. Kapalnya terawat dan crew profesional.',
                'traveled_at' => '2026-11-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'rizal-pratama',
                'reviewer_name' => 'Tiara Lestari',
                'reviewer_location' => 'Indonesia',
                'tour_title' => 'Island Hopping',
                'rating' => 5,
                'review_text' => 'Pulau Padar saat matahari terbit luar biasa. Pelayanannya sangat profesional.',
                'traveled_at' => '2026-10-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'siti-rahmawati',
                'reviewer_name' => 'Claire Dubois',
                'reviewer_location' => 'Prancis',
                'tour_title' => 'Gili & Lombok',
                'rating' => 4,
                'review_text' => 'Siti mengenalkan kami pada kuliner dan kerajinan Sasak. Tur yang santai dan menyenangkan.',
                'traveled_at' => '2026-11-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'siti-rahmawati',
                'reviewer_name' => 'Fajar Ramadhan',
                'reviewer_location' => 'Indonesia',
                'tour_title' => 'Desa Sade',
                'rating' => 5,
                'review_text' => 'Penjelasan budaya Sasak di Desa Sade sangat mendalam. Anak-anak juga senang.',
                'traveled_at' => '2026-09-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
            [
                'guide_slug' => 'naomi-sinaga',
                'reviewer_name' => 'Lena Fischer',
                'reviewer_location' => 'Jerman',
                'tour_title' => 'Danau Toba',
                'rating' => 4,
                'review_text' => 'Naomi menjelaskan budaya Batak dengan antusias. Kunjungan ke Samosir sangat berkesan.',
                'traveled_at' => '2026-10-15',
                'guide_response' => null,
                'guide_response_at' => null,
            ],
        ];
    }

    /**
     * Melengkapi tiap guide menjadi 10 ulasan dengan campuran bintang 5 dan 4,
     * sehingga rata-rata rating bervariasi (4.3 sampai 5.0) dan filter rating bisa didemokan.
     * Isinya deterministik (tanpa random) supaya hasilnya sama setiap kali seeder dijalankan.
     *
     * slug => [nama pendek guide, rating ulasan tambahan, judul tur]
     */
    private function generatedReviews(): array
    {
        $plans = [
            'i-wayan-sudarma'      => ['Wayan', [5, 5, 5, 5, 5, 4, 5], ['Ritual Melukat', 'Subak & Hutan', 'Tur Keluarga']],
            'ni-kadek-ayu-lestari' => ['Kadek', [5, 5, 5, 5, 5, 5, 4, 5], ['Pasar Tradisional', 'Kuliner Denpasar', 'Jamu & Herbal']],
            'gede-ariantara'       => ['Gede', [5, 5, 5, 5, 5, 5, 5, 5], ['Sunrise Batur', 'Kaldera Batur', 'Geologi Gunung']],
            'ketut-suweta'         => ['Ketut', [5, 5, 4, 5, 5, 4, 5, 5], ['Snorkeling Penida', 'Manta Point', 'Pantai Tersembunyi']],
            'putu-saraswati'       => ['Putu', [5, 5, 5, 4, 5, 5, 5, 5], ['Pura Tampaksiring', 'Seni Ukir', 'Upacara Adat']],
            'made-sukadana'        => ['Made', [5, 4, 5, 5, 4, 5, 4, 5], ['Trekking Munduk', 'Birdwatching', 'Air Terjun']],
            'bima-arya-prasetya'   => ['Bima', [5, 5, 5, 4, 5, 5, 4, 5], ['Borobudur Sunrise', 'Keraton Yogyakarta', 'Batik & Kerajinan']],
            'rizal-pratama'        => ['Kapten Rizal', [5, 5, 5, 5, 4, 5, 5, 5], ['Ekspedisi Komodo', 'Pulau Padar', 'Island Hopping']],
            'siti-rahmawati'       => ['Siti', [4, 5, 4, 5, 4, 5, 4, 5], ['Desa Sade', 'Gili & Lombok', 'Kuliner Sasak']],
            'naomi-sinaga'         => ['Naomi', [4, 4, 5, 4, 4, 5, 4, 4, 5], ['Danau Toba', 'Budaya Batak', 'Pulau Samosir']],
        ];

        $reviewers = [
            ['Emily Carter', 'Inggris'], ['Daniel Novak', 'Ceko'], ['Sofia Rossi', 'Italia'],
            ['Budi Santoso', 'Indonesia'], ['Hannah Muller', 'Swiss'], ['Kenji Sato', 'Jepang'],
            ['Dewi Anggraini', 'Indonesia'], ['Lucas Silva', 'Brasil'], ['Mei Lin', 'Singapura'],
            ['Arman Hakim', 'Indonesia'], ['Chloe Martin', 'Kanada'], ['Ravi Kumar', 'India'],
            ['Anna Kowalski', 'Polandia'], ['Reza Pratama', 'Indonesia'], ['Isabella Garcia', 'Meksiko'],
            ['Tom Hughes', 'Selandia Baru'], ['Larasati Putri', 'Indonesia'], ['Oskar Lindberg', 'Swedia'],
            ['Nina Petrova', 'Rusia'], ['Yoga Permana', 'Indonesia'],
        ];

        $fiveStar = [
            '%s sangat ramah dan menjelaskan semuanya dengan jelas. Pengalaman yang tidak terlupakan!',
            'Wawasan %s tentang budaya setempat luar biasa. Kami belajar banyak hal baru.',
            'Tur bersama %s berjalan tepat waktu dan sangat menyenangkan. Sangat direkomendasikan.',
            '%s tahu tempat-tempat tersembunyi yang tidak ada di buku panduan. Terima kasih banyak!',
            'Komunikasinya mudah dan %s sabar menemani kami. Pasti akan memesan lagi.',
            'Kami merasa aman dan nyaman bersama %s sepanjang perjalanan. Hasil foto-fotonya juga bagus.',
            '%s menyesuaikan rute dengan minat kami. Pelayanan yang sangat personal.',
            'Cerita-cerita %s membuat setiap lokasi terasa hidup. Perjalanan terbaik kami di Indonesia.',
            'Profesional, jujur soal biaya, dan menyenangkan. %s layak mendapat bintang lima.',
            'Keluarga kami sangat terkesan dengan keramahan %s. Anak-anak pun senang.',
            '%s membantu kami memahami tradisi lokal dengan cara yang santai dan mudah dipahami.',
            'Jadwal rapi dan penjelasan lengkap dari %s. Sepadan dengan tarifnya.',
        ];

        $fourStar = [
            'Secara keseluruhan bagus, %s ramah dan berpengetahuan. Hanya jadwal yang sedikit molor.',
            'Tur bersama %s menyenangkan, meskipun cuaca kurang mendukung. Tetap berkesan.',
            '%s sangat membantu. Sebaiknya berangkat lebih pagi agar lokasi tidak terlalu ramai.',
            'Penjelasan %s menarik dan mudah dipahami. Rute bisa dibuat sedikit lebih singkat.',
            'Pengalaman yang baik bersama %s, hanya saja waktu di tiap lokasi terasa agak terburu-buru.',
            '%s ramah dan komunikatif. Kami berharap ada lebih banyak pilihan tempat makan.',
        ];

        $reviews = [];
        $guideIndex = 0;

        foreach ($plans as $slug => [$shortName, $ratings, $tours]) {
            foreach ($ratings as $i => $rating) {
                [$name, $country] = $reviewers[($guideIndex * 3 + $i) % count($reviewers)];
                $pool = $rating >= 5 ? $fiveStar : $fourStar;
                $month = 3 + (($guideIndex + $i) % 9);

                $reviews[] = [
                    'guide_slug' => $slug,
                    'reviewer_name' => $name,
                    'reviewer_location' => $country,
                    'tour_title' => $tours[$i % count($tours)],
                    'rating' => $rating,
                    'review_text' => sprintf($pool[($guideIndex + $i) % count($pool)], $shortName),
                    'traveled_at' => sprintf('2026-%02d-15', $month),
                    'guide_response' => null,
                    'guide_response_at' => null,
                ];
            }

            $guideIndex++;
        }

        return $reviews;
    }
}