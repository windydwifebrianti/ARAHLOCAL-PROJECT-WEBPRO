/**
 * ARAHLOCAL — Centralized Mock Data & LocalStorage State Store (Frontend Simulation)
 * Data konsisten lintas halaman: Homepage, Find a Guide, Guide Profile, Booking,
 * User Profile, Tour Guide Dashboard, dan Admin Dashboard.
 */
(function (window) {
  'use strict';

  const STORE_KEY = 'arahlocal_frontend_state_v1';

  const DESTINATIONS = [
    {
      id: 'bali',
      name: 'Bali',
      province: 'Bali',
      timezone: 'WITA (UTC+8)',
      guideCount: 142,
      startRate: 210000,
      image: 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/83/Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg/960px-Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg',
      tagline: { id: 'Pura suci, pantai eksotis, & budaya Subak', en: 'Sacred temples, coastal cliffs & Subak heritage' }
    },
    {
      id: 'yogyakarta',
      name: 'Yogyakarta',
      province: 'DI Yogyakarta',
      timezone: 'WIB (UTC+7)',
      guideCount: 86,
      startRate: 185000,
      image: 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/10/Borobudur_in_the_Afternoon.jpg/960px-Borobudur_in_the_Afternoon.jpg',
      tagline: { id: 'Warisan candi, keraton, & seni batik', en: 'Ancient temples, royal heritage & batik craft' }
    },
    {
      id: 'labuan-bajo',
      name: 'Labuan Bajo',
      province: 'Nusa Tenggara Timur',
      timezone: 'WITA (UTC+8)',
      guideCount: 54,
      startRate: 290000,
      image: 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/Pulau_Padar_1.jpg/960px-Pulau_Padar_1.jpg',
      tagline: { id: 'Pulau Padar, Komodo, & ekspedisi phinisi', en: 'Padar Island, Komodo & phinisi sailing' }
    },
    {
      id: 'bromo',
      name: 'Gunung Bromo',
      province: 'Jawa Timur',
      timezone: 'WIB (UTC+7)',
      guideCount: 68,
      startRate: 220000,
      image: 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f2/Bromo_sunrise_May2014.jpg/960px-Bromo_sunrise_May2014.jpg',
      tagline: { id: 'Kaldera vulkanik & matahari terbit di atas awan', en: 'Volcanic caldera & sunrise above the clouds' }
    },
    {
      id: 'raja-ampat',
      name: 'Raja Ampat',
      province: 'Papua Barat Daya',
      timezone: 'WIT (UTC+9)',
      guideCount: 32,
      startRate: 340000,
      image: 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a7/Pulau_Piaynemo%2C_Raja_Ampat.jpg/960px-Pulau_Piaynemo%2C_Raja_Ampat.jpg',
      tagline: { id: 'Gugusan karst Piaynemo & surga terumbu karang', en: 'Piaynemo karst islands & pristine coral reefs' }
    },
    {
      id: 'lombok',
      name: 'Lombok',
      province: 'Nusa Tenggara Barat',
      timezone: 'WITA (UTC+8)',
      guideCount: 61,
      startRate: 195000,
      image: 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0d/Rinjani_Mountain_Segara_Anak_Lake.jpg/960px-Rinjani_Mountain_Segara_Anak_Lake.jpg',
      tagline: { id: 'Pantai tropis, budaya Sasak, & Gunung Rinjani', en: 'Tropical coves, Sasak heritage & Mount Rinjani' }
    },
    {
      id: 'danau-toba',
      name: 'Danau Toba',
      province: 'Sumatera Utara',
      timezone: 'WIB (UTC+7)',
      guideCount: 44,
      startRate: 180000,
      image: 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Lake_Toba_and_the_surrounding_hills.jpg/960px-Lake_Toba_and_the_surrounding_hills.jpg',
      tagline: { id: 'Danau vulkanik megah & tradisi Batak Samosir', en: 'Volcanic highland lake & Samosir Batak culture' }
    },
    {
      id: 'ubud',
      name: 'Ubud',
      province: 'Bali',
      timezone: 'WITA (UTC+8)',
      guideCount: 79,
      startRate: 230000,
      image: 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/960px-Rice_terraces%2C_Bali.jpg',
      tagline: { id: 'Terasering hijau, ritual melukat, & seni tradisional', en: 'Emerald rice terraces, melukat rituals & arts' }
    }
  ];

  const GUIDES = [
    {
      id: 1,
      slug: 'i-wayan-sudarma',
      name: 'I Wayan Sudarma',
      headline: { id: 'Naturalis & Budayawan Lokal Ubud', en: 'Ubud Native Naturalist' },
      license: 'HPI-BLI-8941',
      verified: true,
      city: 'Ubud',
      province: 'Bali',
      region: 'Ubud & Gianyar, Bali',
      timezone: 'WITA (UTC+8)',
      gender: 'male',
      rating: 4.98,
      reviewCount: 142,
      toursCompleted: 148,
      experienceYears: 8,
      hourlyRate: 250000,
      responseTime: '< 15 mnt',
      availabilityLabel: { id: 'Tersedia Pekan Ini', en: 'Available This Week' },
      languages: ['Indonesian', 'Balinese', 'English', 'Japanese'],
      interests: ['Budaya & Sejarah', 'Alam & Trekking', 'Spiritual & Ritual'],
      specialties: [
        { id: 'Ritual Melukat', en: 'Melukat Ritual' },
        { id: 'Subak Agro-Forestry', en: 'Subak Agro-Forestry' },
        { id: 'Filosofi Tri Hita Karana', en: 'Tri Hita Karana Heritage' }
      ],
      photo: 'https://randomuser.me/api/portraits/men/32.jpg',
      coverPhoto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/960px-Rice_terraces%2C_Bali.jpg',
      gallery: [
        'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f7/Bali_-_bathing_%28Melukat%29_at_Pura_Tirta_Empul_%282025%29_-_img_07.jpg/960px-Bali_-_bathing_%28Melukat%29_at_Pura_Tirta_Empul_%282025%29_-_img_07.jpg',
        'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg/960px-Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg',
        'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/960px-Rice_terraces%2C_Bali.jpg',
        'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/2016_Pasar_Pabean.jpg/960px-2016_Pasar_Pabean.jpg',
        'https://upload.wikimedia.org/wikipedia/commons/thumb/8/83/Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg/960px-Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg',
        'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7d/Mount_Bromo_at_sunrise%2C_showing_its_volcanoes_and_Mount_Semeru_%28background%29.jpg/960px-Mount_Bromo_at_sunrise%2C_showing_its_volcanoes_and_Mount_Semeru_%28background%29.jpg'
      ],
      quote: {
        id: '“Di Ubud, Anda bukan sekadar turis; Anda adalah tamu pura, keluarga kami, dan mitra menjaga kelestarian alam Bali.”',
        en: '“In Ubud, you are never merely a tourist; you are our temple guest, our family, and our partner in keeping Bali sacred.”'
      },
      shortBio: {
        id: 'Tetua adat & kurator konservasi Subak. Mendampingi ritual penyucian Melukat, jelajah sawah organik, dan kuliner rumah tradisional.',
        en: 'Cultural storyteller & Subak conservation curator guiding authentic Melukat rituals, organic terrace walks, and family kitchen feasts.'
      },
      overview: {
        id: 'Om Swastyastu, saya Wayan. Lahir dan besar di jantung Gianyar, hanya beberapa langkah dari perbukitan Campuhan tempat kakek saya merawat sistem irigasi tradisional Subak. Memandu bukan sekadar profesi bagi saya, melainkan tanggung jawab budaya untuk menjembatani wisatawan agar mengenal kehidupan Bali yang sesungguhnya tanpa terburu-buru.',
        en: 'Om Swastyastu, I am Wayan. Born and raised in the heart of Gianyar, steps from Campuhan ridge where my grandfather tended ancient Subak rice terraces. Guiding is my cultural calling to connect curious travelers with unhurried, genuine Balinese life.'
      },
      certifications: [
        { title: { id: 'Pemandu Bersertifikat HPI', en: 'Government Certified Guide (HPI)' }, detail: 'Lisensi HPI-BLI-8941 • Aktif hingga 2028' },
        { title: { id: 'Pertolongan Pertama Lapangan (CPR)', en: 'Wilderness First Aid & CPR' }, detail: 'Palang Merah Indonesia (PMI) • Diperbarui 2025' },
        { title: { id: 'S1 Pengelolaan Warisan Budaya', en: 'B.A. Cultural Heritage Management' }, detail: 'Universitas Udayana • Cum Laude' },
        { title: { id: 'Etika Pariwisata Berkelanjutan', en: 'Eco-Certified Green Guide' }, detail: 'Zero kickback • 100% mendukung petani & warung lokal' }
      ],
      inclusions: [
        { id: 'Tur privat 100% disesuaikan dengan minat & ritme Anda', en: '100% private tour tailored to your pace and interests' },
        { id: 'Kain sarung & selendang adat untuk kunjungan pura', en: 'Traditional sarong & sash for sacred temple visits' },
        { id: 'Air mineral isi ulang, kelapa muda segar, & buah musiman', en: 'Refillable drinking water, fresh coconut & seasonal fruit' }
      ],
      exclusions: [
        { id: 'Tiket masuk pura / donasi desa adat (±Rp 50.000 di lokasi)', en: 'Temple conservation fees (~Rp 50,000 paid on-site)' },
        { id: 'Makan siang pribadi di warung lokal pilihan', en: 'Personal lunch bills at local warungs' },
        { id: 'Transportasi mobil AC (tersedia sebagai add-on opsional)', en: 'Private AC vehicle (available as optional add-on)' }
      ],
      weeklySlots: [
        { day: 'Sen', dayEn: 'Mon', date: '2026-12-07', num: '07', status: 'available', label: '08:00 - 17:00' },
        { day: 'Sel', dayEn: 'Tue', date: '2026-12-08', num: '08', status: 'available', label: '08:00 - 13:00' },
        { day: 'Rab', dayEn: 'Wed', date: '2026-12-09', num: '09', status: 'booked', label: 'Terisi' },
        { day: 'Kam', dayEn: 'Thu', date: '2026-12-10', num: '10', status: 'available', label: '08:00 - 17:00' },
        { day: 'Jum', dayEn: 'Fri', date: '2026-12-11', num: '11', status: 'available', label: '13:00 - 18:00' },
        { day: 'Sab', dayEn: 'Sat', date: '2026-12-12', num: '12', status: 'available', label: '08:00 - 17:00' },
        { day: 'Min', dayEn: 'Sun', date: '2026-12-13', num: '13', status: 'available', label: '08:00 - 16:00' }
      ]
    },
    {
      id: 2,
      slug: 'ni-kadek-ayu-lestari',
      name: 'Ni Kadek Ayu Lestari',
      headline: { id: 'Sejarawan Kuliner & Herbalis Jamu', en: 'Herbalist & Culinary Historian' },
      license: 'HPI-BLI-6104',
      verified: true,
      city: 'Denpasar',
      province: 'Bali',
      region: 'Denpasar & Sanur, Bali',
      timezone: 'WITA (UTC+8)',
      gender: 'female',
      rating: 4.96,
      reviewCount: 118,
      toursCompleted: 124,
      experienceYears: 6,
      hourlyRate: 220000,
      responseTime: '< 20 mnt',
      availabilityLabel: { id: 'Instan Booking', en: 'Instant Booking' },
      languages: ['Indonesian', 'English', 'French'],
      interests: ['Kuliner & Pasar', 'Budaya & Sejarah', 'Belanja Lokal'],
      specialties: [
        { id: 'Jelajah Pasar Tradisional', en: 'Traditional Market Crawls' },
        { id: 'Racik Jamu & Rempah', en: 'Jamu & Spice Alchemy' },
        { id: 'Kuliner Pusaka Bali', en: 'Balinese Heritage Cuisine' }
      ],
      photo: 'https://randomuser.me/api/portraits/women/44.jpg',
      coverPhoto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/2016_Pasar_Pabean.jpg/960px-2016_Pasar_Pabean.jpg',
      gallery: ['https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/2016_Pasar_Pabean.jpg/960px-2016_Pasar_Pabean.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/83/Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg/960px-Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg/960px-Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/960px-Rice_terraces%2C_Bali.jpg'],
      quote: {
        id: '“Rasa dan cerita rempah di pasar pagi adalah jendela terbaik untuk mengenal kehangatan masyarakat Bali.”',
        en: '“Morning market spices and heirloom recipes are the warmest doorway into Balinese life.”'
      },
      shortBio: {
        id: 'Peneliti kuliner pusaka dan herbalis jamu tradisional. Mengajak wisatawan menjelajahi pasar subuh dan dapur autentik Sanur.',
        en: 'Heritage culinary researcher and herbalist guiding travelers through dawn spice markets and family kitchens in Denpasar & Sanur.'
      },
      overview: {
        id: 'Saya Kadek Ayu, pecinta gastronomi tradisional Nusantara. Bersama saya, Anda akan mencicipi jajanan pasar langka, belajar meracik jamu loloh khas Bali, serta bertemu langsung dengan para ibu perajin kuliner di Denpasar dan Sanur.',
        en: 'I am Kadek Ayu, a traditional Indonesian gastronomy enthusiast. Join me to taste rare morning delicacies, craft Balinese herbal tonics, and meet local culinary artisans.'
      },
      certifications: [
        { title: { id: 'Pemandu Kuliner Bersertifikat HPI', en: 'HPI Certified Culinary Guide' }, detail: 'Lisensi HPI-BLI-6104 • Aktif' },
        { title: { id: 'Sertifikasi Keamanan Pangan Lokal', en: 'Food Hygiene & Safe Street Food' }, detail: 'Dinas Kesehatan Bali • 2025' }
      ],
      inclusions: [
        { id: 'Kunjungan 5+ titik kuliner lokal & pencicipan jajanan pasar', en: 'Visits to 5+ hidden culinary stops with tasting samples' },
        { id: 'Resep digital jamu & bumbu basa genep', en: 'Digital recipe booklet of Balinese spices & jamu' }
      ],
      exclusions: [
        { id: 'Belanja oleh-oleh pribadi & minuman tambahan', en: 'Personal souvenirs & extra beverages' }
      ],
      weeklySlots: [
        { day: 'Sen', dayEn: 'Mon', date: '2026-12-07', num: '07', status: 'available', label: '07:00 - 14:00' },
        { day: 'Sel', dayEn: 'Tue', date: '2026-12-08', num: '08', status: 'available', label: '07:00 - 14:00' },
        { day: 'Rab', dayEn: 'Wed', date: '2026-12-09', num: '09', status: 'available', label: '07:00 - 14:00' },
        { day: 'Kam', dayEn: 'Thu', date: '2026-12-10', num: '10', status: 'booked', label: 'Terisi' },
        { day: 'Jum', dayEn: 'Fri', date: '2026-12-11', num: '11', status: 'available', label: '08:00 - 15:00' },
        { day: 'Sab', dayEn: 'Sat', date: '2026-12-12', num: '12', status: 'available', label: '07:00 - 15:00' },
        { day: 'Min', dayEn: 'Sun', date: '2026-12-13', num: '13', status: 'available', label: '07:00 - 13:00' }
      ]
    },
    {
      id: 3,
      slug: 'gede-ariantara',
      name: 'Gede Ariantara',
      headline: { id: 'Pemandu Gunung Bersertifikat APGI', en: 'APGI Certified Mountain Leader' },
      license: 'APGI-BLI-3310',
      verified: true,
      city: 'Kintamani',
      province: 'Bali',
      region: 'Mount Batur & Kintamani, Bali',
      timezone: 'WITA (UTC+8)',
      gender: 'male',
      rating: 4.99,
      reviewCount: 210,
      toursCompleted: 315,
      experienceYears: 9,
      hourlyRate: 240000,
      responseTime: '< 10 mnt',
      availabilityLabel: { id: 'Tersedia Pekan Ini', en: 'Available This Week' },
      languages: ['Indonesian', 'Balinese', 'English', 'German'],
      interests: ['Alam & Trekking', 'Fotografi', 'Petualangan'],
      specialties: [
        { id: 'Sunrise Gunung Batur', en: 'Volcano Sunrise Trek' },
        { id: 'Geologi Kaldera', en: 'Caldera Geology Walk' },
        { id: 'Kopi Arabika Kintamani', en: 'Kintamani Coffee Trail' }
      ],
      photo: 'https://randomuser.me/api/portraits/men/75.jpg',
      coverPhoto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f2/Bromo_sunrise_May2014.jpg/960px-Bromo_sunrise_May2014.jpg',
      gallery: ['https://upload.wikimedia.org/wikipedia/commons/thumb/7/7d/Mount_Bromo_at_sunrise%2C_showing_its_volcanoes_and_Mount_Semeru_%28background%29.jpg/960px-Mount_Bromo_at_sunrise%2C_showing_its_volcanoes_and_Mount_Semeru_%28background%29.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f2/Bromo_sunrise_May2014.jpg/960px-Bromo_sunrise_May2014.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/83/Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg/960px-Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg/960px-Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg'],
      quote: {
        id: '“Setiap jalur pendakian memiliki cerita geologi dan keindahan alam yang layak dinikmati dengan aman.”',
        en: '“Every volcanic ridge tells a geological story best experienced safely at sunrise.”'
      },
      shortBio: {
        id: 'Pemandu gunung bersertifikat APGI dan ahli geologi kaldera Batur. Telah memandu lebih dari 300 pendakian sunrise dengan standar keselamatan tinggi.',
        en: 'APGI certified mountain leader and Batur caldera specialist with 300+ safe sunrise treks led across Bali & East Java.'
      },
      overview: {
        id: 'Saya Gede Ariantara, pemandu pendakian profesional asal Kintamani. Saya mengutamakan ritme berjalan yang nyaman untuk pemula maupun pendaki berpengalaman, memilih jalur tenang bebas keramaian untuk momen matahari terbit terbaik.',
        en: 'I am Gede Ariantara, a certified mountain leader from Kintamani. I focus on safe pacing and quieter scenic ridges for unforgettable volcano sunrises.'
      },
      certifications: [
        { title: { id: 'Mountain Leader APGI', en: 'APGI Certified Mountain Guide' }, detail: 'Asosiasi Pemandu Gunung Indonesia • Aktif' },
        { title: { id: 'Wilderness First Responder', en: 'Wilderness First Responder' }, detail: 'Sertifikasi Rescue & P3K Gunung' }
      ],
      inclusions: [
        { id: 'Senter kepala, trekking pole, & sarapan hangat di puncak', en: 'Headlamp, trekking poles & warm summit breakfast' },
        { id: 'Panduan keselamatan & dokumentasi foto sunrise', en: 'Safety briefing & sunrise photography assistance' }
      ],
      exclusions: [
        { id: 'Retribusi kawasan wisata & antar-jemput hotel', en: 'National park entry fee & hotel transfer' }
      ],
      weeklySlots: [
        { day: 'Sen', dayEn: 'Mon', date: '2026-12-07', num: '07', status: 'available', label: '04:00 - 11:00' },
        { day: 'Sel', dayEn: 'Tue', date: '2026-12-08', num: '08', status: 'booked', label: 'Terisi' },
        { day: 'Rab', dayEn: 'Wed', date: '2026-12-09', num: '09', status: 'available', label: '04:00 - 11:00' },
        { day: 'Kam', dayEn: 'Thu', date: '2026-12-10', num: '10', status: 'available', label: '04:00 - 11:00' },
        { day: 'Jum', dayEn: 'Fri', date: '2026-12-11', num: '11', status: 'available', label: '04:00 - 11:00' },
        { day: 'Sab', dayEn: 'Sat', date: '2026-12-12', num: '12', status: 'available', label: '04:00 - 12:00' },
        { day: 'Min', dayEn: 'Sun', date: '2026-12-13', num: '13', status: 'available', label: '04:00 - 12:00' }
      ]
    },
    {
      id: 4,
      slug: 'ketut-suweta',
      name: 'Ketut Suweta',
      headline: { id: 'Pemandu Bahari & Penyelam PADI', en: 'Maritime Guide & PADI Diver' },
      license: 'PADI-ID-2804',
      verified: true,
      city: 'Nusa Penida',
      province: 'Bali',
      region: 'Nusa Penida & Lembongan, Bali',
      timezone: 'WITA (UTC+8)',
      gender: 'male',
      rating: 4.95,
      reviewCount: 90,
      toursCompleted: 112,
      experienceYears: 7,
      hourlyRate: 280000,
      responseTime: '< 25 mnt',
      availabilityLabel: { id: 'Tersedia Pekan Ini', en: 'Available This Week' },
      languages: ['Indonesian', 'English'],
      interests: ['Bahari & Snorkeling', 'Petualangan', 'Alam & Trekking'],
      specialties: [
        { id: 'Konservasi Pari Manta', en: 'Manta Sanctuary Snorkeling' },
        { id: 'Teluk Tersembunyi', en: 'Secret Coastal Coves' },
        { id: 'Keselamatan Laut', en: 'Marine Safety Navigation' }
      ],
      photo: 'https://randomuser.me/api/portraits/men/52.jpg',
      coverPhoto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/84/Raja_Ampat_Santa_Claus_Pygmy_Seahorse.jpg/960px-Raja_Ampat_Santa_Claus_Pygmy_Seahorse.jpg',
      gallery: ['https://upload.wikimedia.org/wikipedia/commons/thumb/8/84/Raja_Ampat_Santa_Claus_Pygmy_Seahorse.jpg/960px-Raja_Ampat_Santa_Claus_Pygmy_Seahorse.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/83/Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg/960px-Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a7/Pulau_Piaynemo%2C_Raja_Ampat.jpg/960px-Pulau_Piaynemo%2C_Raja_Ampat.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0d/Rinjani_Mountain_Segara_Anak_Lake.jpg/960px-Rinjani_Mountain_Segara_Anak_Lake.jpg'],
      quote: {
        id: '“Laut adalah rumah bersama; mari menjelajahi keindahan terumbu karang Nusa Penida dengan tetap menjaganya.”',
        en: '“The ocean is our shared home—let us explore Nusa Penida’s reefs with care and respect.”'
      },
      shortBio: {
        id: 'Pelaut lokal dan pelindung kawasan Pari Manta. Menguasai arus Selat Lombok dan titik snorkeling paling jernih di Nusa Penida.',
        en: 'Local island mariner and manta conservation advocate skilled in Lombok Strait currents and pristine snorkeling coves.'
      },
      overview: {
        id: 'Besar di pesisir Nusa Penida membuat saya hafal kondisi pasang surut dan lokasi terbaik bertemu pari manta secara etis tanpa mengganggu habitatnya.',
        en: 'Raised on Nusa Penida’s coast, I know the safest tides and ethical ways to encounter manta rays and vibrant coral gardens.'
      },
      certifications: [
        { title: { id: 'PADI Rescue Diver', en: 'PADI Rescue Diver' }, detail: 'PADI-ID-2804 • Aktif' },
        { title: { id: 'Konservasi Terumbu Karang', en: 'Coral Reef Conservation Guide' }, detail: 'Nusa Penida Marine Park' }
      ],
      inclusions: [
        { id: 'Masker, snorkel, pelampung, & briefing arus laut', en: 'Mask, snorkel, life vest & ocean safety briefing' }
      ],
      exclusions: [
        { id: 'Sewa perahu privat & tiket fast boat dari Sanur', en: 'Private boat charter & fast boat ticket from Sanur' }
      ],
      weeklySlots: [
        { day: 'Sen', dayEn: 'Mon', date: '2026-12-07', num: '07', status: 'available', label: '08:00 - 15:00' },
        { day: 'Sel', dayEn: 'Tue', date: '2026-12-08', num: '08', status: 'available', label: '08:00 - 15:00' },
        { day: 'Rab', dayEn: 'Wed', date: '2026-12-09', num: '09', status: 'available', label: '08:00 - 15:00' },
        { day: 'Kam', dayEn: 'Thu', date: '2026-12-10', num: '10', status: 'available', label: '08:00 - 15:00' },
        { day: 'Jum', dayEn: 'Fri', date: '2026-12-11', num: '11', status: 'booked', label: 'Terisi' },
        { day: 'Sab', dayEn: 'Sat', date: '2026-12-12', num: '12', status: 'available', label: '08:00 - 16:00' },
        { day: 'Min', dayEn: 'Sun', date: '2026-12-13', num: '13', status: 'available', label: '08:00 - 16:00' }
      ]
    },
    {
      id: 5,
      slug: 'putu-saraswati',
      name: 'Putu Saraswati',
      headline: { id: 'Pemandu Pura Sakral & Tenun Alami', en: 'Sacred Temple & Textile Docent' },
      license: 'HPI-BLI-5192',
      verified: true,
      city: 'Tampaksiring',
      province: 'Bali',
      region: 'Ubud & Tampaksiring, Bali',
      timezone: 'WITA (UTC+8)',
      gender: 'female',
      rating: 4.97,
      reviewCount: 85,
      toursCompleted: 96,
      experienceYears: 6,
      hourlyRate: 230000,
      responseTime: '< 20 mnt',
      availabilityLabel: { id: 'Instan Booking', en: 'Instant Booking' },
      languages: ['Indonesian', 'English', 'Dutch'],
      interests: ['Budaya & Sejarah', 'Spiritual & Ritual', 'Seni & Kerajinan'],
      specialties: [
        { id: 'Tenun Pewarna Alami', en: 'Natural Dye Weaving' },
        { id: 'Pura Kuno Tirta Empul', en: 'Ancient Tirta Temples' }
      ],
      photo: 'https://randomuser.me/api/portraits/women/68.jpg',
      coverPhoto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f7/Bali_-_bathing_%28Melukat%29_at_Pura_Tirta_Empul_%282025%29_-_img_07.jpg/960px-Bali_-_bathing_%28Melukat%29_at_Pura_Tirta_Empul_%282025%29_-_img_07.jpg',
      gallery: ['https://upload.wikimedia.org/wikipedia/commons/thumb/f/f7/Bali_-_bathing_%28Melukat%29_at_Pura_Tirta_Empul_%282025%29_-_img_07.jpg/960px-Bali_-_bathing_%28Melukat%29_at_Pura_Tirta_Empul_%282025%29_-_img_07.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/960px-Rice_terraces%2C_Bali.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/62/Batik_Artisan_Applying_Wax_with_Canting_in_Trusmi_Cirebon_Indonesia.jpg/960px-Batik_Artisan_Applying_Wax_with_Canting_in_Trusmi_Cirebon_Indonesia.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg/960px-Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg'],
      quote: {
        id: '“Tradisi hidup melalui tangan para perajin yang merawat warisan leluhur dengan penuh ketulusan.”',
        en: '“Living heritage endures through the hands of artisans who preserve ancestral wisdom.”'
      },
      shortBio: {
        id: 'Penuntun situs sakral Tampaksiring dan pelestari tenun pewarna alami. Mengajak wisatawan mengenal arsitektur pura dan komunitas perajin.',
        en: 'Cultural docent of Tampaksiring sacred temples and natural-dye weaving collectives in Gianyar.'
      },
      overview: {
        id: 'Saya berbagi kisah sejarah pura kuno abad ke-11 di lembah Sungai Pakerisan serta mempertemukan Anda langsung dengan kelompok penenun tradisional.',
        en: 'I share the living history of 11th-century temples in the Pakerisan valley and connect you with traditional women weavers.'
      },
      certifications: [
        { title: { id: 'Pemandu Budaya HPI', en: 'HPI Cultural Heritage Guide' }, detail: 'HPI-BLI-5192 • Aktif' }
      ],
      inclusions: [
        { id: 'Pendampingan etiket pura & kunjungan studio tenun lokal', en: 'Temple etiquette guidance & local weaving studio visit' }
      ],
      exclusions: [
        { id: 'Tiket masuk cagar budaya & pembelian kain tenun', en: 'Heritage entrance tickets & personal textile purchases' }
      ],
      weeklySlots: [
        { day: 'Sen', dayEn: 'Mon', date: '2026-12-07', num: '07', status: 'available', label: '09:00 - 16:00' },
        { day: 'Sel', dayEn: 'Tue', date: '2026-12-08', num: '08', status: 'available', label: '09:00 - 16:00' },
        { day: 'Rab', dayEn: 'Wed', date: '2026-12-09', num: '09', status: 'available', label: '09:00 - 16:00' },
        { day: 'Kam', dayEn: 'Thu', date: '2026-12-10', num: '10', status: 'available', label: '09:00 - 16:00' },
        { day: 'Jum', dayEn: 'Fri', date: '2026-12-11', num: '11', status: 'available', label: '09:00 - 16:00' },
        { day: 'Sab', dayEn: 'Sat', date: '2026-12-12', num: '12', status: 'booked', label: 'Terisi' },
        { day: 'Min', dayEn: 'Sun', date: '2026-12-13', num: '13', status: 'available', label: '09:00 - 15:00' }
      ]
    },
    {
      id: 6,
      slug: 'made-sukadana',
      name: 'Made Sukadana',
      headline: { id: 'Botanis Hutan Hujan & Ekowisata', en: 'Eco Rainforest Botanist' },
      license: 'ECO-BLI-1190',
      verified: true,
      city: 'Munduk',
      province: 'Bali',
      region: 'Munduk & Bali Utara',
      timezone: 'WITA (UTC+8)',
      gender: 'male',
      rating: 4.94,
      reviewCount: 76,
      toursCompleted: 89,
      experienceYears: 11,
      hourlyRate: 210000,
      responseTime: '< 30 mnt',
      availabilityLabel: { id: 'Tersedia Pekan Ini', en: 'Available This Week' },
      languages: ['Indonesian', 'English'],
      interests: ['Alam & Trekking', 'Fotografi', 'Ekowisata'],
      specialties: [
        { id: 'Botani Hutan Hujan', en: 'Rainforest Botany' },
        { id: 'Pengamatan Burung Endemik', en: 'Endemic Bird Watching' }
      ],
      photo: 'https://randomuser.me/api/portraits/men/22.jpg',
      coverPhoto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/960px-Rice_terraces%2C_Bali.jpg',
      gallery: ['https://upload.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/960px-Rice_terraces%2C_Bali.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg/960px-Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Lake_Toba_and_the_surrounding_hills.jpg/960px-Lake_Toba_and_the_surrounding_hills.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/83/Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg/960px-Bali_-_Pura_Tirta_Empul_%282025%29_-_img_22.jpg'],
      quote: {
        id: '“Hutan hujan Munduk menyimpan harmoni flora dan suara alam yang menenangkan jiwa.”',
        en: '“Munduk’s highland rainforest holds a quiet symphony of native flora and endemic birds.”'
      },
      shortBio: {
        id: 'Pemandu hutan hujan Munduk & pemerhati burung endemik. Membuka jalur trekking air terjun tersembunyi dan kebun cengkeh organik.',
        en: 'Munduk rainforest guide and birding specialist leading peaceful waterfall trails and organic spice plantations.'
      },
      overview: {
        id: 'Selama lebih dari 11 tahun saya mendampingi peneliti alam, fotografer satwa, dan keluarga menikmati kesejukan dataran tinggi Bali Utara.',
        en: 'For over 11 years I have guided nature lovers, photographers, and families through the cool highlands of North Bali.'
      },
      certifications: [
        { title: { id: 'Eco-Tourism Certified Guide', en: 'Eco-Tourism Certified Guide' }, detail: 'ECO-BLI-1190 • Aktif' }
      ],
      inclusions: [
        { id: 'Teropong pengamatan burung & pencicipan kopi kebun lokal', en: 'Binoculars for birding & local highland coffee tasting' }
      ],
      exclusions: [
        { id: 'Tiket masuk air terjun & makan siang', en: 'Waterfall entrance tickets & lunch' }
      ],
      weeklySlots: [
        { day: 'Sen', dayEn: 'Mon', date: '2026-12-07', num: '07', status: 'available', label: '07:00 - 15:00' },
        { day: 'Sel', dayEn: 'Tue', date: '2026-12-08', num: '08', status: 'available', label: '07:00 - 15:00' },
        { day: 'Rab', dayEn: 'Wed', date: '2026-12-09', num: '09', status: 'available', label: '07:00 - 15:00' },
        { day: 'Kam', dayEn: 'Thu', date: '2026-12-10', num: '10', status: 'available', label: '07:00 - 15:00' },
        { day: 'Jum', dayEn: 'Fri', date: '2026-12-11', num: '11', status: 'available', label: '07:00 - 15:00' },
        { day: 'Sab', dayEn: 'Sat', date: '2026-12-12', num: '12', status: 'available', label: '07:00 - 15:00' },
        { day: 'Min', dayEn: 'Sun', date: '2026-12-13', num: '13', status: 'booked', label: 'Terisi' }
      ]
    },
    {
      id: 7,
      slug: 'bima-arya-prasetya',
      name: 'Bima Arya Prasetya',
      headline: { id: 'Pemandu Cagar Budaya & Sejarah Jawa', en: 'Borobudur & Javanese Heritage Guide' },
      license: 'HPI-DIY-4421',
      verified: true,
      city: 'Yogyakarta',
      province: 'DI Yogyakarta',
      region: 'Yogyakarta & Borobudur',
      timezone: 'WIB (UTC+7)',
      gender: 'male',
      rating: 4.97,
      reviewCount: 134,
      toursCompleted: 162,
      experienceYears: 7,
      hourlyRate: 200000,
      responseTime: '< 15 mnt',
      availabilityLabel: { id: 'Instan Booking', en: 'Instant Booking' },
      languages: ['Indonesian', 'English', 'Japanese'],
      interests: ['Budaya & Sejarah', 'Seni & Kerajinan', 'Kuliner & Pasar'],
      specialties: [
        { id: 'Filosofi Relief Borobudur', en: 'Borobudur Relief Storytelling' },
        { id: 'Keraton & Kotagede', en: 'Royal Palace & Kotagede' },
        { id: 'Workshop Batik Tulis', en: 'Hand-Drawn Batik Workshop' }
      ],
      photo: 'https://randomuser.me/api/portraits/men/41.jpg',
      coverPhoto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/10/Borobudur_in_the_Afternoon.jpg/960px-Borobudur_in_the_Afternoon.jpg',
      gallery: ['https://upload.wikimedia.org/wikipedia/commons/thumb/1/10/Borobudur_in_the_Afternoon.jpg/960px-Borobudur_in_the_Afternoon.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/62/Batik_Artisan_Applying_Wax_with_Canting_in_Trusmi_Cirebon_Indonesia.jpg/960px-Batik_Artisan_Applying_Wax_with_Canting_in_Trusmi_Cirebon_Indonesia.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/2016_Pasar_Pabean.jpg/960px-2016_Pasar_Pabean.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/f/f2/Bromo_sunrise_May2014.jpg/960px-Bromo_sunrise_May2014.jpg'],
      quote: {
        id: '“Setiap pahatan batu di Borobudur dan sudut lorong Kotagede menyimpan kisah peradaban Jawa yang memukau.”',
        en: '“Every stone carving at Borobudur and quiet Kotagede alley reveals timeless Javanese wisdom.”'
      },
      shortBio: {
        id: 'Lulusan Arkeologi UGM & pemandu resmi HPI DIY. Menghidupkan kisah relief Borobudur, Keraton Yogyakarta, hingga workshop batik tulis.',
        en: 'UGM Archaeology graduate & licensed Yogyakarta guide bringing Borobudur reliefs, Keraton heritage, and batik studios to life.'
      },
      overview: {
        id: 'Halo, saya Bima! Sebagai warga asli Yogyakarta dengan latar belakang arkeologi, saya senang mengajak wisatawan lokal maupun mancanegara menyelami sejarah Mataram, kerajinan perak Kotagede, dan kuliner angkringan autentik.',
        en: 'Hello, I am Bima! With a background in archaeology, I love introducing travelers to Javanese temple symbolism, Kotagede silver crafts, and authentic local street food.'
      },
      certifications: [
        { title: { id: 'Lisensi HPI DI Yogyakarta', en: 'HPI Yogyakarta Official License' }, detail: 'HPI-DIY-4421 • Aktif hingga 2028' },
        { title: { id: 'S1 Arkeologi UGM', en: 'B.A. Archaeology — UGM' }, detail: 'Spesialisasi Cagar Budaya Jawa' }
      ],
      inclusions: [
        { id: 'Narasi sejarah mendalam & rekomendasi kuliner lokal', en: 'In-depth historical storytelling & local dining curation' },
        { id: 'Kunjungan studio perajin batik tulis tradisional', en: 'Visit to an authentic family batik workshop' }
      ],
      exclusions: [
        { id: 'Tiket naik stupa Borobudur / Prambanan & transportasi', en: 'Borobudur/Prambanan climb tickets & transport' }
      ],
      weeklySlots: [
        { day: 'Sen', dayEn: 'Mon', date: '2026-12-07', num: '07', status: 'available', label: '06:00 - 16:00' },
        { day: 'Sel', dayEn: 'Tue', date: '2026-12-08', num: '08', status: 'available', label: '06:00 - 16:00' },
        { day: 'Rab', dayEn: 'Wed', date: '2026-12-09', num: '09', status: 'available', label: '06:00 - 16:00' },
        { day: 'Kam', dayEn: 'Thu', date: '2026-12-10', num: '10', status: 'available', label: '06:00 - 16:00' },
        { day: 'Jum', dayEn: 'Fri', date: '2026-12-11', num: '11', status: 'available', label: '08:00 - 16:00' },
        { day: 'Sab', dayEn: 'Sat', date: '2026-12-12', num: '12', status: 'available', label: '06:00 - 17:00' },
        { day: 'Min', dayEn: 'Sun', date: '2026-12-13', num: '13', status: 'booked', label: 'Terisi' }
      ]
    },
    {
      id: 8,
      slug: 'rizal-pratama',
      name: 'Kapten Rizal Pratama',
      headline: { id: 'Pemandu Ekspedisi Bahari Komodo', en: 'Komodo Maritime Expedition Guide' },
      license: 'HPI-NTT-7720',
      verified: true,
      city: 'Labuan Bajo',
      province: 'Nusa Tenggara Timur',
      region: 'Labuan Bajo & Komodo, NTT',
      timezone: 'WITA (UTC+8)',
      gender: 'male',
      rating: 4.98,
      reviewCount: 108,
      toursCompleted: 130,
      experienceYears: 10,
      hourlyRate: 320000,
      responseTime: '< 20 mnt',
      availabilityLabel: { id: 'Tersedia Pekan Ini', en: 'Available This Week' },
      languages: ['Indonesian', 'English', 'Spanish'],
      interests: ['Bahari & Snorkeling', 'Petualangan', 'Fotografi'],
      specialties: [
        { id: 'Trekking Pulau Padar', en: 'Padar Island Sunrise Trek' },
        { id: 'Taman Nasional Komodo', en: 'Komodo National Park' },
        { id: 'Snorkeling Pink Beach', en: 'Pink Beach Reef Safari' }
      ],
      photo: 'https://randomuser.me/api/portraits/men/64.jpg',
      coverPhoto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/Pulau_Padar_1.jpg/960px-Pulau_Padar_1.jpg',
      gallery: ['https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/Pulau_Padar_1.jpg/960px-Pulau_Padar_1.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/84/Raja_Ampat_Santa_Claus_Pygmy_Seahorse.jpg/960px-Raja_Ampat_Santa_Claus_Pygmy_Seahorse.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/a7/Pulau_Piaynemo%2C_Raja_Ampat.jpg/960px-Pulau_Piaynemo%2C_Raja_Ampat.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0d/Rinjani_Mountain_Segara_Anak_Lake.jpg/960px-Rinjani_Mountain_Segara_Anak_Lake.jpg'],
      quote: {
        id: '“Perairan Komodo adalah permata timur Indonesia—keselamatan keluarga dan pengalaman otentik selalu jadi prioritas.”',
        en: '“Komodo waters are Eastern Indonesia’s crown jewel—your safety and wonder come first.”'
      },
      shortBio: {
        id: 'Kapten lokal & pemandu ekspedisi Labuan Bajo berpengalaman 10 tahun. Ahli navigasi Pulau Padar, Pink Beach, dan spot pari manta.',
        en: '10-year Labuan Bajo maritime guide specializing in Padar Island, Pink Beach, and family-safe Komodo expeditions.'
      },
      overview: {
        id: 'Saya Rizal, lahir di Flores dan besar bersama kapal phinisi. Saya membantu keluarga, pasangan, dan solo traveler merancang rute pulau di Taman Nasional Komodo dengan jadwal ideal menghindari keramaian.',
        en: 'I am Rizal, raised in Flores aboard phinisi boats. I help families and explorers craft well-paced Komodo itineraries away from peak crowds.'
      },
      certifications: [
        { title: { id: 'Pemandu Taman Nasional Komodo', en: 'Komodo National Park Certified' }, detail: 'HPI-NTT-7720 • Aktif' },
        { title: { id: 'Sea Safety & First Aid', en: 'Maritime Safety & First Aid' }, detail: 'BASARNAS Certified' }
      ],
      inclusions: [
        { id: 'Perencanaan rute pulau & pendampingan keselamatan bahari', en: 'Island itinerary curation & marine safety guidance' }
      ],
      exclusions: [
        { id: 'Tiket masuk TN Komodo & charter kapal phinisi/speedboat', en: 'Komodo Park fee & private boat charter' }
      ],
      weeklySlots: [
        { day: 'Sen', dayEn: 'Mon', date: '2026-12-07', num: '07', status: 'available', label: '06:00 - 17:00' },
        { day: 'Sel', dayEn: 'Tue', date: '2026-12-08', num: '08', status: 'available', label: '06:00 - 17:00' },
        { day: 'Rab', dayEn: 'Wed', date: '2026-12-09', num: '09', status: 'booked', label: 'Terisi' },
        { day: 'Kam', dayEn: 'Thu', date: '2026-12-10', num: '10', status: 'available', label: '06:00 - 17:00' },
        { day: 'Jum', dayEn: 'Fri', date: '2026-12-11', num: '11', status: 'available', label: '06:00 - 17:00' },
        { day: 'Sab', dayEn: 'Sat', date: '2026-12-12', num: '12', status: 'available', label: '06:00 - 17:00' },
        { day: 'Min', dayEn: 'Sun', date: '2026-12-13', num: '13', status: 'available', label: '06:00 - 17:00' }
      ]
    },
    {
      id: 9,
      slug: 'siti-rahmawati',
      name: 'Siti Rahmawati',
      headline: { id: 'Pemandu Budaya Sasak & Ekowisata Lombok', en: 'Sasak Culture & Lombok Eco Guide' },
      license: 'HPI-NTB-2091',
      verified: true,
      city: 'Lombok',
      province: 'Nusa Tenggara Barat',
      region: 'Lombok & Gili, NTB',
      timezone: 'WITA (UTC+8)',
      gender: 'female',
      rating: 4.92,
      reviewCount: 64,
      toursCompleted: 78,
      experienceYears: 5,
      hourlyRate: 195000,
      responseTime: '< 20 mnt',
      availabilityLabel: { id: 'Instan Booking', en: 'Instant Booking' },
      languages: ['Indonesian', 'English', 'French'],
      interests: ['Budaya & Sejarah', 'Alam & Trekking', 'Kuliner & Pasar'],
      specialties: [
        { id: 'Desa Adat Sade & Tenun', en: 'Sade Village & Weaving' },
        { id: 'Pantai Selatan Lombok', en: 'South Lombok Coves' }
      ],
      photo: 'https://randomuser.me/api/portraits/women/26.jpg',
      coverPhoto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/0d/Rinjani_Mountain_Segara_Anak_Lake.jpg/960px-Rinjani_Mountain_Segara_Anak_Lake.jpg',
      gallery: ['https://upload.wikimedia.org/wikipedia/commons/thumb/0/0d/Rinjani_Mountain_Segara_Anak_Lake.jpg/960px-Rinjani_Mountain_Segara_Anak_Lake.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/84/Raja_Ampat_Santa_Claus_Pygmy_Seahorse.jpg/960px-Raja_Ampat_Santa_Claus_Pygmy_Seahorse.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/2016_Pasar_Pabean.jpg/960px-2016_Pasar_Pabean.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/6/62/Batik_Artisan_Applying_Wax_with_Canting_in_Trusmi_Cirebon_Indonesia.jpg/960px-Batik_Artisan_Applying_Wax_with_Canting_in_Trusmi_Cirebon_Indonesia.jpg'],
      quote: {
        id: '“Lombok memadukan keramahan budaya Sasak dengan keindahan pantai dan perbukitan hijau yang masih alami.”',
        en: '“Lombok blends heartfelt Sasak hospitality with unspoiled coastal hills and turquoise bays.”'
      },
      shortBio: {
        id: 'Pemandu ramah asal Lombok yang mengkhususkan diri pada wisata desa adat Sasak, tenun songket, air terjun Senaru, dan pantai selatan.',
        en: 'Warm local guide from Lombok specializing in Sasak heritage villages, songket weaving, Senaru waterfalls, and southern beaches.'
      },
      overview: {
        id: 'Saya Siti, siap mendampingi perjalanan solo traveler perempuan, keluarga, maupun rombongan kecil menjelajahi sisi hangat dan autentik Pulau Lombok.',
        en: 'I am Siti, ready to host solo female travelers, families, and small groups exploring the authentic beauty of Lombok.'
      },
      certifications: [
        { title: { id: 'Pemandu Wisata HPI NTB', en: 'HPI NTB Certified Guide' }, detail: 'HPI-NTB-2091 • Aktif' }
      ],
      inclusions: [
        { id: 'Pendampingan lokal & kunjungan komunitas perajin Sasak', en: 'Local guiding & Sasak artisan village introduction' }
      ],
      exclusions: [
        { id: 'Transportasi & tiket masuk objek wisata', en: 'Transport & attraction entrance fees' }
      ],
      weeklySlots: [
        { day: 'Sen', dayEn: 'Mon', date: '2026-12-07', num: '07', status: 'available', label: '08:00 - 17:00' },
        { day: 'Sel', dayEn: 'Tue', date: '2026-12-08', num: '08', status: 'available', label: '08:00 - 17:00' },
        { day: 'Rab', dayEn: 'Wed', date: '2026-12-09', num: '09', status: 'available', label: '08:00 - 17:00' },
        { day: 'Kam', dayEn: 'Thu', date: '2026-12-10', num: '10', status: 'available', label: '08:00 - 17:00' },
        { day: 'Jum', dayEn: 'Fri', date: '2026-12-11', num: '11', status: 'available', label: '08:00 - 17:00' },
        { day: 'Sab', dayEn: 'Sat', date: '2026-12-12', num: '12', status: 'available', label: '08:00 - 17:00' },
        { day: 'Min', dayEn: 'Sun', date: '2026-12-13', num: '13', status: 'available', label: '08:00 - 17:00' }
      ]
    },
    {
      id: 10,
      slug: 'naomi-sinaga',
      name: 'Naomi Sinaga',
      headline: { id: 'Penutur Budaya Batak & Danau Toba', en: 'Batak Heritage & Lake Toba Storyteller' },
      license: 'HPI-SUMUT-1482',
      verified: false,
      city: 'Samosir',
      province: 'Sumatera Utara',
      region: 'Danau Toba & Samosir, Sumut',
      timezone: 'WIB (UTC+7)',
      gender: 'female',
      rating: 4.91,
      reviewCount: 52,
      toursCompleted: 60,
      experienceYears: 4,
      hourlyRate: 185000,
      responseTime: '< 30 mnt',
      availabilityLabel: { id: 'Tersedia Pekan Ini', en: 'Available This Week' },
      languages: ['Indonesian', 'English', 'German'],
      interests: ['Budaya & Sejarah', 'Alam & Trekking', 'Kuliner & Pasar'],
      specialties: [
        { id: 'Sejarah Rumah Bolon & Ulos', en: 'Rumah Bolon & Ulos Heritage' },
        { id: 'Panorama Bukit Holbung', en: 'Holbung Hill Panorama' }
      ],
      photo: 'https://randomuser.me/api/portraits/women/12.jpg',
      coverPhoto: 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Lake_Toba_and_the_surrounding_hills.jpg/960px-Lake_Toba_and_the_surrounding_hills.jpg',
      gallery: ['https://upload.wikimedia.org/wikipedia/commons/thumb/c/c4/Lake_Toba_and_the_surrounding_hills.jpg/960px-Lake_Toba_and_the_surrounding_hills.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c7/2016_Pasar_Pabean.jpg/960px-2016_Pasar_Pabean.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg/960px-Bali_%E2%80%93_Rice_terrace_%282687339411%29.jpg', 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/10/Borobudur_in_the_Afternoon.jpg/960px-Borobudur_in_the_Afternoon.jpg'],
      quote: {
        id: '“Horas! Di tepian Danau Toba, setiap tenunan ulos dan perbukitan hijau bercerita tentang persaudaraan.”',
        en: '“Horas! Along Lake Toba’s shores, every woven ulos and misty hill tells a story of kinship.”'
      },
      shortBio: {
        id: 'Pemandu lokal Pulau Samosir yang antusias memperkenalkan tradisi Batak, sejarah kaldera Toba, kopi Sidikalang, dan Bukit Holbung.',
        en: 'Samosir local storyteller sharing Batak traditions, Toba caldera geology, highland coffee, and scenic Holbung trails.'
      },
      overview: {
        id: 'Horas! Saya Naomi Sinaga. Mari menikmati ketenangan Danau Toba, berkunjung ke kampung adat Ambarita, dan mencicipi kopi dataran tinggi bersama warga lokal.',
        en: 'Horas! I am Naomi Sinaga. Let us enjoy the serenity of Lake Toba, visit Ambarita heritage village, and taste freshly roasted highland coffee.'
      },
      certifications: [
        { title: { id: 'Pemandu Lokal Geopark Kaldera Toba', en: 'Toba Caldera Geopark Local Guide' }, detail: 'Sedang proses pembaruan sertifikasi HPI' }
      ],
      inclusions: [
        { id: 'Tur budaya Pulau Samosir & pengenalan tenun Ulos', en: 'Samosir cultural tour & Ulos weaving introduction' }
      ],
      exclusions: [
        { id: 'Tiket feri penyeberangan & makan pribadi', en: 'Lake ferry crossing & personal meals' }
      ],
      weeklySlots: [
        { day: 'Sen', dayEn: 'Mon', date: '2026-12-07', num: '07', status: 'available', label: '08:00 - 16:00' },
        { day: 'Sel', dayEn: 'Tue', date: '2026-12-08', num: '08', status: 'available', label: '08:00 - 16:00' },
        { day: 'Rab', dayEn: 'Wed', date: '2026-12-09', num: '09', status: 'available', label: '08:00 - 16:00' },
        { day: 'Kam', dayEn: 'Thu', date: '2026-12-10', num: '10', status: 'available', label: '08:00 - 16:00' },
        { day: 'Jum', dayEn: 'Fri', date: '2026-12-11', num: '11', status: 'available', label: '08:00 - 16:00' },
        { day: 'Sab', dayEn: 'Sat', date: '2026-12-12', num: '12', status: 'available', label: '08:00 - 16:00' },
        { day: 'Min', dayEn: 'Sun', date: '2026-12-13', num: '13', status: 'available', label: '08:00 - 16:00' }
      ]
    }
  ];

  const INITIAL_STATE = {
    user: {
      loggedIn: true,
      role: 'traveler',
      name: 'Raditya Pratama',
      email: 'raditya.pratama@email.com',
      phone: '+62 812-3456-7890',
      birthDate: '1996-08-14',
      city: 'Bandung, Indonesia',
      memberSince: 'Maret 2024',
      verified: true,
      languages: ['Bahasa Indonesia (ID)', 'English (EN)'],
      bio: 'Penikmat budaya lokal, kopi Nusantara, dan trekking ringan.',
      avatar: 'https://randomuser.me/api/portraits/men/36.jpg'
    },
    favorites: [1, 7],
    bookings: [
      {
        id: 'BOOK-ARH-81249',
        guideId: 1,
        guideName: 'I Wayan Sudarma',
        guidePhoto: 'https://randomuser.me/api/portraits/men/32.jpg',
        destination: 'Ubud & Gianyar, Bali',
        date: '2026-12-12',
        timeSlot: '08:00 - 12:00 WITA',
        durationHours: 4,
        guests: 2,
        addonTransport: false,
        guideFee: 1000000,
        platformFee: 50000,
        addonFee: 0,
        total: 1050000,
        status: 'confirmed',
        paymentStatus: 'paid',
        paymentMethod: 'QRIS / Virtual Account (Simulasi)',
        meetingPoint: 'Puri Saren Agung, Ubud',
        notes: 'Tertarik pada sejarah Subak dan kuliner lokal.',
        reviewed: false,
        travelerName: 'Raditya Pratama'
      },
      {
        id: 'BOOK-YOG-44282',
        guideId: 7,
        guideName: 'Bima Arya Prasetya',
        guidePhoto: 'https://randomuser.me/api/portraits/men/41.jpg',
        destination: 'Yogyakarta & Borobudur',
        date: '2026-11-18',
        timeSlot: '07:00 - 11:00 WIB',
        durationHours: 4,
        guests: 2,
        addonTransport: false,
        guideFee: 800000,
        platformFee: 40000,
        addonFee: 0,
        total: 840000,
        status: 'completed',
        paymentStatus: 'paid',
        paymentMethod: 'Kartu Kredit / Debit (Simulasi)',
        meetingPoint: 'Gerbang Utama Candi Borobudur',
        notes: 'Fokus cerita relief dan workshop batik tulis.',
        reviewed: true,
        userRating: 5,
        travelerName: 'Raditya Pratama'
      },
      {
        id: 'BOOK-LBJ-90511',
        guideId: 8,
        guideName: 'Kapten Rizal Pratama',
        guidePhoto: 'https://randomuser.me/api/portraits/men/64.jpg',
        destination: 'Labuan Bajo & Komodo, NTT',
        date: '2026-12-20',
        timeSlot: '07:00 - 11:00 WITA',
        durationHours: 4,
        guests: 3,
        addonTransport: false,
        guideFee: 1280000,
        platformFee: 64000,
        addonFee: 0,
        total: 1344000,
        status: 'pending',
        paymentStatus: 'paid',
        paymentMethod: 'Transfer Bank VA (Simulasi)',
        meetingPoint: 'Pelabuhan Marina Labuan Bajo',
        notes: 'Rencana sunrise Pulau Padar dan snorkeling.',
        reviewed: false,
        travelerName: 'Raditya Pratama'
      },
      {
        id: 'BOOK-BTL-31904',
        guideId: 3,
        guideName: 'Gede Ariantara',
        guidePhoto: 'https://randomuser.me/api/portraits/men/75.jpg',
        destination: 'Mount Batur & Kintamani, Bali',
        date: '2026-11-02',
        timeSlot: '04:00 - 08:00 WITA',
        durationHours: 4,
        guests: 2,
        addonTransport: false,
        guideFee: 960000,
        platformFee: 48000,
        addonFee: 0,
        total: 1008000,
        status: 'cancelled',
        paymentStatus: 'refunded',
        paymentMethod: 'QRIS (Simulasi)',
        meetingPoint: 'Basecamp Toya Bungkah, Kintamani',
        notes: 'Perubahan jadwal penerbangan.',
        reviewed: false,
        travelerName: 'Raditya Pratama'
      }
    ],
    reviews: [
      {
        id: 'REV-1',
        guideId: 1,
        author: 'Sarah Mitchell',
        country: 'Australia',
        avatar: 'https://randomuser.me/api/portraits/women/65.jpg',
        date: 'Nov 2026',
        tag: 'Ritual Melukat',
        rating: 5,
        text: 'Wayan sangat luar biasa! Alih-alih membawa kami ke tempat wisata yang penuh sesak, beliau mengajak ke mata air suci tersembunyi dan menjelaskan setiap filosofi budaya Bali dengan penuh kehangatan.',
        reply: 'Matur suksma Sarah! Senang sekali bisa berbagi cerita Subak dan pura desa kami bersama keluarga Anda.'
      },
      {
        id: 'REV-2',
        guideId: 1,
        author: 'Lucas Becker',
        country: 'Jerman',
        avatar: 'https://randomuser.me/api/portraits/men/18.jpg',
        date: 'Okt 2026',
        tag: 'Subak & Hutan',
        rating: 5,
        text: 'Pengetahuan Wayan tentang ekologi irigasi tradisional Subak dan tanaman obat lokal benar-benar mengesankan. Bahasa Inggrisnya sangat lancar dan mudah dipahami.',
        reply: ''
      },
      {
        id: 'REV-3',
        guideId: 1,
        author: 'Rian & Annisa',
        country: 'Indonesia',
        avatar: 'https://randomuser.me/api/portraits/men/29.jpg',
        date: 'Okt 2026',
        tag: 'Tur Keluarga',
        rating: 5,
        text: 'Luar biasa ramah! Bli Wayan memperlakukan kami seperti keluarga sendiri. Anak-anak senang sekali belajar memetik buah kakao langsung di kebun.',
        reply: 'Terima kasih banyak Mas Rian dan Mbak Annisa, sampai jumpa lagi di Ubud!'
      },
      {
        id: 'REV-4',
        guideId: 7,
        author: 'Raditya Pratama',
        country: 'Indonesia',
        avatar: 'https://randomuser.me/api/portraits/men/36.jpg',
        date: 'Nov 2026',
        tag: 'Cagar Budaya',
        rating: 5,
        text: 'Sebagai wisatawan lokal, saya takjub betapa dalamnya pengetahuan Mas Bima tentang sejarah relief Candi Borobudur. Pengalaman yang sangat edukatif!',
        reply: 'Matur nuwun Mas Raditya! Senang sekali bisa menemani eksplorasi sejarah di Yogyakarta.'
      }
    ],
    messages: {
      1: [
        { from: 'guide', text: 'Om Swastyastu! Terima kasih sudah menghubungi saya di ARAHLOCAL. Ada rencana perjalanan ke Ubud tanggal berapa?', time: '09:15' },
        { from: 'user', text: 'Halo Bli Wayan, kami berencana ke Ubud tanggal 12 Desember untuk 2 orang. Apakah rute Subak cocok untuk pemula?', time: '09:18' },
        { from: 'guide', text: 'Sangat cocok! Jalurnya landai, rindang, dan bisa kita sesuaikan dengan ritme santai sambil menikmati kelapa muda segar.', time: '09:20' }
      ],
      7: [
        { from: 'guide', text: 'Halo Mas Raditya! Terima kasih atas ulasannya setelah tur Borobudur kemarin.', time: 'Kemarin' },
        { from: 'user', text: 'Sama-sama Mas Bima! Lain kali kami ingin coba tur Kotagede dan batik.', time: 'Kemarin' }
      ],
      8: [
        { from: 'guide', text: 'Halo! Permintaan booking Labuan Bajo sudah saya terima. Apakah perlu rekomendasi waktu terbaik naik ke puncak Padar?', time: '14:05' }
      ]
    },
    notifications: [
      { id: 'N1', title: { id: 'Booking Dikonfirmasi', en: 'Booking Confirmed' }, body: { id: 'I Wayan Sudarma telah mengonfirmasi reservasi BOOK-ARH-81249.', en: 'I Wayan Sudarma confirmed your reservation BOOK-ARH-81249.' }, time: '10 mnt lalu', read: false },
      { id: 'N2', title: { id: 'Pesan Baru dari Pemandu', en: 'New Message from Guide' }, body: { id: 'Kapten Rizal Pratama mengirim pesan terkait jadwal Labuan Bajo.', en: 'Captain Rizal sent a message regarding Labuan Bajo.' }, time: '1 jam lalu', read: false },
      { id: 'N3', title: { id: 'Pengingat Ulasan', en: 'Review Reminder' }, body: { id: 'Terima kasih telah mengulas perjalanan Anda bersama Bima Arya Prasetya.', en: 'Thank you for reviewing your trip with Bima Arya Prasetya.' }, time: '2 hari lalu', read: true }
    ],
    guideAvailability: [
      { id: 'AV-1', date: '2026-12-07', start: '08:00', end: '17:00', status: 'available', note: 'Full Day Ubud & Subak' },
      { id: 'AV-2', date: '2026-12-08', start: '08:00', end: '13:00', status: 'available', note: 'Morning Melukat Slot' },
      { id: 'AV-3', date: '2026-12-09', start: '08:00', end: '16:00', status: 'unavailable', note: 'Upacara Adat Banjar' },
      { id: 'AV-4', date: '2026-12-10', start: '08:00', end: '17:00', status: 'available', note: 'Tersedia Privat' },
      { id: 'AV-5', date: '2026-12-12', start: '08:00', end: '12:00', status: 'booked', note: 'BOOK-ARH-81249 (Raditya)' }
    ],
    adminUsers: [
      { id: 'USR-001', name: 'Raditya Pratama', email: 'raditya.pratama@email.com', role: 'Traveler', city: 'Bandung', joined: '2024-03-14', status: 'Active' },
      { id: 'USR-002', name: 'Windy Dwi Febrianti', email: 'windydf25@gmail.com', role: 'Traveler', city: 'Bandung', joined: '2026-11-02', status: 'Active' },
      { id: 'USR-003', name: 'Sarah Mitchell', email: 'sarah.m@oztravel.au', role: 'Traveler', city: 'Melbourne', joined: '2025-07-19', status: 'Active' },
      { id: 'USR-004', name: 'I Wayan Sudarma', email: 'wayan.ubud@arahlocal.id', role: 'Tour Guide', city: 'Ubud, Bali', joined: '2024-01-10', status: 'Active' },
      { id: 'USR-005', name: 'Bima Arya Prasetya', email: 'bima.jogja@arahlocal.id', role: 'Tour Guide', city: 'Yogyakarta', joined: '2024-06-22', status: 'Active' },
      { id: 'USR-006', name: 'Dina Lusiyana', email: 'admin@arahlocal.id', role: 'Administrator', city: 'Bandung', joined: '2024-01-01', status: 'Active' }
    ],
    adminVerifications: [
      { id: 'VER-101', name: 'Naomi Sinaga', photo: 'https://randomuser.me/api/portraits/women/12.jpg', city: 'Danau Toba & Samosir', docType: 'KTP + Sertifikat Geopark Toba', licenseNo: 'HPI-SUMUT-1482', submitted: '2026-12-01', status: 'pending' },
      { id: 'VER-102', name: 'Hendra Wijaya', photo: 'https://randomuser.me/api/portraits/men/75.jpg', city: 'Gunung Bromo, Jatim', docType: 'KTP + Lisensi APGI & P3K', licenseNo: 'APGI-JTM-5519', submitted: '2026-12-02', status: 'pending' },
      { id: 'VER-103', name: 'Ni Kadek Ayu Lestari', photo: 'https://randomuser.me/api/portraits/women/44.jpg', city: 'Denpasar & Sanur, Bali', docType: 'KTP + Lisensi HPI Bali', licenseNo: 'HPI-BLI-6104', submitted: '2026-11-20', status: 'approved' }
    ],
    adminReports: [
      { id: 'RPT-201', reporter: 'Lucas Becker', reported: 'Akun Penawaran Tidak Resmi #881', category: 'Pelanggaran Tarif', description: 'Meminta pembayaran tunai tambahan di luar rincian estimasi aplikasi.', date: '2026-12-01', status: 'in_review' },
      { id: 'RPT-202', reporter: 'Raditya Pratama', reported: 'Kendala Pembatalan #BOOK-BTL-31904', category: 'Bantuan Refund', description: 'Konfirmasi status pengembalian dana simulasi pembatalan 48 jam.', date: '2026-11-28', status: 'resolved' }
    ]
  };

  function loadState() {
    try {
      const raw = localStorage.getItem(STORE_KEY);
      if (raw) {
        const parsed = JSON.parse(raw);
        return Object.assign({}, JSON.parse(JSON.stringify(INITIAL_STATE)), parsed);
      }
    } catch (e) {}
    return JSON.parse(JSON.stringify(INITIAL_STATE));
  }

  function saveState(state) {
    try {
      localStorage.setItem(STORE_KEY, JSON.stringify(state));
    } catch (e) {}
    window.dispatchEvent(new CustomEvent('arahlocal:statechange'));
  }

  function getGuideById(idOrSlug) {
    return GUIDES.find(function (g) {
      return String(g.id) === String(idOrSlug) || g.slug === String(idOrSlug);
    }) || GUIDES[0];
  }

  window.ArahLocalData = {
    DESTINATIONS: DESTINATIONS,
    GUIDES: GUIDES,
    getGuideById: getGuideById,
    loadState: loadState,
    saveState: saveState,
    resetState: function () {
      try { localStorage.removeItem(STORE_KEY); } catch (e) {}
      window.dispatchEvent(new CustomEvent('arahlocal:statechange'));
    }
  };
})(window);
