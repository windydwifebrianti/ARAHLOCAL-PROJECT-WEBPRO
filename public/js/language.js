/**
 * ARAHLOCAL — Centralized Bilingual Dictionary & Language Controller
 * DEFAULT LANGUAGE: Bahasa Indonesia ('id')
 * ALTERNATIVE LANGUAGE: English ('en')
 */
(function (window) {
  'use strict';

  const STORAGE_KEY = 'arahlocal_lang';

  const DICTIONARY = {
    id: {
      // Navigation & Common
      'nav.home': 'Beranda',
      'nav.find_guide': 'Cari Pemandu',
      'nav.about': 'Tentang Kami',
      'nav.bookings': 'Riwayat Booking',
      'nav.profile': 'Profil Saya',
      'nav.guide_dash': 'Dashboard Pemandu',
      'nav.admin_dash': 'Dashboard Admin',
      'nav.sign_in': 'Masuk',
      'nav.sign_up': 'Daftar',
      'nav.logout': 'Keluar',
      'nav.notifications': 'Notifikasi',
      'nav.mark_all_read': 'Tandai semua dibaca',
      'nav.support': 'Pusat Bantuan',
      'nav.back_home': 'Kembali ke Beranda',
      'nav.demo_portals': 'Portal Demo',

      // Common actions & labels
      'common.search': 'Cari',
      'common.view_profile': 'Lihat Profil',
      'common.book_now': 'Pesan Pemandu',
      'common.chat_guide': 'Chat Pemandu',
      'common.save': 'Simpan Perubahan',
      'common.cancel': 'Batal',
      'common.close': 'Tutup',
      'common.confirm': 'Konfirmasi',
      'common.submit': 'Kirim',
      'common.detail': 'Lihat Detail',
      'common.per_hour': '/jam',
      'common.hourly_rate': 'Tarif per Jam',
      'common.verified': 'Terverifikasi',
      'common.all': 'Semua',
      'common.reset_filters': 'Reset Filter',
      'common.hours': 'jam',
      'common.guests': 'peserta',
      'common.reviews': 'ulasan',
      'common.tours': 'tur',
      'common.available': 'Tersedia',
      'common.booked': 'Terisi',
      'common.unavailable': 'Tidak Tersedia',
      'common.simulation_note': 'Simulasi Frontend — Data tersimpan sementara di browser (localStorage), belum terhubung ke database atau layanan eksternal.',

      // Booking Statuses
      'status.pending': 'Menunggu Konfirmasi',
      'status.confirmed': 'Dikonfirmasi',
      'status.completed': 'Selesai',
      'status.cancelled': 'Dibatalkan',
      'payment.paid': 'Lunas (Escrow Simulasi)',
      'payment.pending': 'Menunggu Pembayaran',
      'payment.refunded': 'Dana Dikembalikan',

      // Homepage Hero
      'hero.badge': 'Pengalaman Wisata Autentik Indonesia • Pemandu Bilingual (ID/EN)',
      'hero.title': 'Temukan Indonesia Lewat Mata Pemandu Lokal.',
      'hero.subtitle': 'Jelajahi destinasi, kenali budaya, dan nikmati perjalanan yang lebih personal bersama pemandu wisata lokal terverifikasi di seluruh Indonesia.',
      'hero.trust_1': '100% Pemandu Lokal Terverifikasi',
      'hero.trust_2': 'Simulasi Booking Aman & Transparan',
      'hero.trust_3': 'Jadwal Fleksibel & Chat Langsung',
      'hero.trust_4': 'Rating 4.9/5 (10.000+ Ulasan)',
      'hero.live_badge': 'Aktif Sekarang di Bali',
      'hero.search_dest_label': 'Destinasi / Kawasan',
      'hero.search_dest_ph': 'Bali, Yogyakarta, Labuan Bajo...',
      'hero.search_date_label': 'Tanggal Perjalanan',
      'hero.search_guests_label': 'Jumlah Peserta',
      'hero.search_cta': 'Cari Pemandu',
      'hero.trending_label': 'Eksplorasi Populer:',

      // Homepage Sections
      'home.dest_eyebrow': 'Destinasi Nusantara',
      'home.dest_title': 'Destinasi Populer di Indonesia',
      'home.dest_subtitle': 'Pilih kota atau pulau tujuanmu dan temukan pemandu lokal berpengalaman yang memahami cerita di balik setiap tempat.',
      'home.dest_view_all': 'Lihat Semua Pemandu',
      'home.guides_eyebrow': 'Pemandu Pilihan',
      'home.guides_title': 'Pemandu Lokal Unggulan',
      'home.guides_subtitle': 'Pemandu bersertifikat dengan ulasan terbaik, tarif transparan per jam, dan penguasaan bahasa asing.',
      'home.why_eyebrow': 'Keunggulan Kami',
      'home.why_title': 'Mengapa Ribuan Wisatawan Memilih ARAHLOCAL',
      'home.why_subtitle': 'Kami menghadirkan kenyamanan, keamanan, dan pengalaman lokal yang otentik dengan menghormati komunitas tuan rumah.',
      'home.why_1_title': '100% Pemandu Lokal Terverifikasi',
      'home.why_1_desc': 'Setiap pemandu melalui pemeriksaan identitas, verifikasi lisensi HPI/kompetensi, serta kurasi profil sebelum aktif.',
      'home.why_2_title': 'Komunikasi Bilingual Langsung',
      'home.why_2_desc': 'Diskusikan rute, kebutuhan khusus, dan titik temu langsung dengan pemandu dalam Bahasa Indonesia maupun Inggris.',
      'home.why_3_title': 'Tarif Transparan per Jam',
      'home.why_3_desc': 'Bandingkan tarif per jam dengan rincian biaya yang jelas tanpa biaya tersembunyi sebelum melakukan pemesanan.',
      'home.why_4_title': 'Pariwisata Berkelanjutan',
      'home.why_4_desc': 'Mendukung ekonomi kreatif lokal dan pelestarian budaya serta ekosistem alam di berbagai destinasi Indonesia.',
      'home.how_eyebrow': 'Langkah Mudah',
      'home.how_title': 'Cara Kerja ARAHLOCAL',
      'home.how_subtitle': 'Terhubung dengan pemandu lokal tepercaya hanya dalam tiga langkah sederhana.',
      'home.how_1_title': 'Cari & Bandingkan',
      'home.how_1_desc': 'Telusuri pemandu terverifikasi berdasarkan destinasi, bahasa, minat wisata, rating, dan tarif per jam.',
      'home.how_2_title': 'Chat & Sesuaikan Jadwal',
      'home.how_2_desc': 'Periksa kalender ketersediaan, diskusikan itinerary, lalu pilih tanggal, jam, serta durasi tur sesuai rencana.',
      'home.how_3_title': 'Jelajahi Secara Autentik',
      'home.how_3_desc': 'Selesaikan simulasi pemesanan, temui pemandu lokalmu, dan nikmati pengalaman wisata Indonesia yang berkesan.',
      'home.testi_eyebrow': 'Kisah Penjelajah',
      'home.testi_title': 'Cerita dari Wisatawan ARAHLOCAL',
      'home.cta_traveler_badge': 'Untuk Wisatawan',
      'home.cta_traveler_title': 'Siap Memulai Perjalanan Indonesia yang Tak Terlupakan?',
      'home.cta_traveler_desc': 'Temukan pemandu lokal ramah hari ini dan jelajahi pesona tersembunyi Nusantara dengan lebih tenang.',
      'home.cta_traveler_btn': 'Mulai Jelajahi Pemandu',
      'home.cta_guide_badge': 'Untuk Pemandu Lokal',
      'home.cta_guide_title': 'Apakah Anda Pemandu Wisata Lokal Indonesia?',
      'home.cta_guide_desc': 'Bergabung bersama ratusan pemandu bersertifikat, atur tarif dan jadwal sendiri, dan bagikan budaya daerahmu ke wisatawan dunia.',
      'home.cta_guide_btn': 'Daftar Sebagai Pemandu',

      // Find a Guide (/guides)
      'guides.eyebrow': 'Pemandu Resmi & Penjaga Kearifan Lokal',
      'guides.title': 'Jelajahi Pemandu Lokal Terverifikasi di Indonesia',
      'guides.subtitle': 'Terhubung langsung dengan pemandu budaya, alam, bahari, dan kuliner terbaik di berbagai penjuru Nusantara.',
      'guides.filter_title': 'Filter Pemandu',
      'guides.filter_location': 'Lokasi / Destinasi',
      'guides.filter_price': 'Tarif Maksimal per Jam (IDR)',
      'guides.filter_gender': 'Preferensi Gender',
      'guides.gender_all': 'Semua',
      'guides.gender_male': 'Pria',
      'guides.gender_female': 'Wanita',
      'guides.filter_lang': 'Bahasa Komunikasi',
      'guides.filter_interest': 'Minat Wisata',
      'guides.filter_rating': 'Rating Minimal',
      'guides.filter_verified': 'Hanya Pemandu Terverifikasi',
      'guides.sort_label': 'Urutkan:',
      'guides.sort_rating': 'Rating Tertinggi',
      'guides.sort_price_asc': 'Harga Terendah',
      'guides.sort_price_desc': 'Harga Tertinggi',
      'guides.showing': 'Menampilkan',
      'guides.of': 'dari',
      'guides.guides_unit': 'pemandu',
      'guides.empty_title': 'Tidak ada pemandu yang cocok dengan filter Anda',
      'guides.empty_desc': 'Coba ubah kata kunci pencarian, perluas rentang tarif, atau reset filter untuk melihat semua pemandu lokal.',
      'guides.concierge_title': 'Butuh Pemandu Khusus?',
      'guides.concierge_desc': 'Tim bantuan lokal kami dapat membantu merekomendasikan pemandu sesuai minat khusus perjalanan Anda.',
      'guides.concierge_btn': 'Hubungi Pusat Bantuan',

      // Guide Profile (/guides/{id})
      'profile_guide.about': 'Tentang Pemandu & Filosofi',
      'profile_guide.gallery': 'Galeri Perjalanan',
      'profile_guide.licenses': 'Sertifikasi, Keamanan & Kualifikasi',
      'profile_guide.inclusions': 'Ketentuan Layanan & Cakupan',
      'profile_guide.included': 'Termasuk dalam Layanan',
      'profile_guide.not_included': 'Tidak Termasuk (Bayar di Lokasi)',
      'profile_guide.schedule': 'Jadwal Ketersediaan Mingguan',
      'profile_guide.reviews': 'Rating & Ulasan Wisatawan',
      'profile_guide.similar': 'Pemandu Terverifikasi Serupa',
      'profile_guide.book_panel_rate': 'Tarif Standar Pemandu',
      'profile_guide.select_date': 'Tanggal Ekspedisi',
      'profile_guide.duration_slot': 'Durasi & Slot Waktu',
      'profile_guide.party_size': 'Jumlah Peserta',
      'profile_guide.addon_transport': 'Tambah Mobil AC + BBM (+Rp 400.000/hari)',
      'profile_guide.guide_fee': 'Honorarium Pemandu',
      'profile_guide.platform_fee': 'Biaya Layanan Platform (5%)',
      'profile_guide.addon_fee': 'Tambahan Transportasi',
      'profile_guide.total_estimate': 'Total Estimasi Biaya',
      'profile_guide.response_time': 'Waktu respons rata-rata',
      'profile_guide.experience': 'Pengalaman',
      'profile_guide.years': 'tahun',
      'profile_guide.service_area': 'Wilayah Layanan',
      'profile_guide.specialties': 'Keahlian & Minat',
      'profile_guide.languages': 'Bahasa',
      'profile_guide.share': 'Bagikan',
      'profile_guide.save': 'Simpan',
      'profile_guide.saved': 'Tersimpan',

      // About Us (/about)
      'about.eyebrow': 'Tentang ARAHLOCAL',
      'about.title': 'Menghubungkan Wisatawan Dunia dengan Cerita Asli Indonesia',
      'about.subtitle': 'ARAHLOCAL lahir dari keyakinan bahwa perjalanan terbaik bukan sekadar melihat tempat baru, melainkan memahaminya bersama warga lokal yang mencintai tanah kelahirannya.',
      'about.story_title': 'Cerita di Balik ARAHLOCAL',
      'about.story_p1': 'Indonesia memiliki lebih dari 17.000 pulau dengan keragaman budaya, sejarah, kuliner, dan alam yang luar biasa. Namun, wisatawan domestik maupun mancanegara kerap kesulitan menemukan pemandu lokal yang transparan, terverifikasi, dan sesuai dengan minat serta bahasa mereka.',
      'about.story_p2': 'ARAHLOCAL hadir sebagai marketplace jasa tour guide lokal berbasis web yang memudahkan perbandingan profil pemandu, transparansi tarif per jam, kalender ketersediaan, serta simulasi pemesanan dalam satu ekosistem modern yang ramah pengguna.',
      'about.vision_title': 'Visi Kami',
      'about.vision_desc': 'Menjadi platform marketplace pemandu wisata lokal terdepan di Indonesia yang mendorong pariwisata autentik, aman, inklusif, dan berkelanjutan.',
      'about.mission_title': 'Misi Kami',
      'about.mission_1': 'Mempermudah wisatawan menemukan dan memesan pemandu lokal sesuai destinasi, bahasa, dan minat.',
      'about.mission_2': 'Memberdayakan pemandu wisata lokal melalui profil terverifikasi dan tarif yang adil serta transparan.',
      'about.mission_3': 'Membangun kepercayaan melalui sistem ulasan terverifikasi, jadwal dinamis, dan layanan bantuan responsif.',

      // Auth (/login, /register)
      'auth.tab_login': 'Masuk (Sign In)',
      'auth.tab_register': 'Daftar (Sign Up)',
      'auth.login_title': 'Selamat Datang Kembali',
      'auth.login_subtitle': 'Lanjutkan petualangan Nusantara Anda dengan masuk ke akun pribadi.',
      'auth.email': 'Alamat Email',
      'auth.password': 'Kata Sandi',
      'auth.confirm_password': 'Konfirmasi Kata Sandi',
      'auth.full_name': 'Nama Lengkap',
      'auth.remember_me': 'Ingat saya di perangkat ini',
      'auth.forgot_pw': 'Lupa Kata Sandi?',
      'auth.login_btn': 'Masuk ke Akun',
      'auth.or_continue': 'ATAU LANJUTKAN DENGAN',
      'auth.google_btn': 'Lanjutkan dengan Google (Simulasi UI)',
      'auth.no_account': 'Belum punya akun?',
      'auth.have_account': 'Sudah punya akun?',
      'auth.register_title': 'Buat Akun Baru',
      'auth.register_subtitle': 'Daftar sekarang untuk memesan tur autentik atau bergabung sebagai pemandu lokal.',
      'auth.role_label': 'Daftar Sebagai',
      'auth.role_traveler': 'Wisatawan (Traveler)',
      'auth.role_guide': 'Pemandu Lokal (Tour Guide)',
      'auth.pw_rule_len': 'Min 8 karakter',
      'auth.pw_rule_upper': 'Huruf besar (A-Z)',
      'auth.pw_rule_num': 'Angka (0-9)',
      'auth.agree_terms': 'Saya menyetujui Syarat & Ketentuan serta Kebijakan Privasi ARAHLOCAL.',
      'auth.register_btn': 'Buat Akun Sekarang',
      'auth.google_reg_btn': 'Daftar dengan Google (Simulasi UI)',

      // User Profile (/profile)
      'user.member_since': 'Member sejak',
      'user.edit_profile': 'Edit Profil',
      'user.stat_total': 'Total Booking',
      'user.stat_upcoming': 'Perjalanan Mendatang',
      'user.stat_completed': 'Perjalanan Selesai',
      'user.stat_favorites': 'Guide Favorit',
      'user.tab_personal': 'Informasi Pribadi',
      'user.tab_bookings': 'Riwayat Pemesanan',
      'user.tab_security': 'Pengaturan Akun & Keamanan',
      'user.personal_title': 'Informasi Pribadi',
      'user.personal_desc': 'Kelola rincian identitas Anda agar pemandu lokal dapat mengenali Anda dengan nyaman.',
      'user.phone': 'Nomor Telepon / WhatsApp',
      'user.birth_date': 'Tanggal Lahir',
      'user.city': 'Kota Asal / Domisili',
      'user.languages': 'Bahasa yang Dikuasai',
      'user.bio': 'Bio Singkat Traveler',
      'user.security_title': 'Pengaturan Akun & Keamanan',
      'user.security_desc': 'Konfigurasikan keamanan kata sandi, preferensi bahasa antarmuka, dan pengaturan akun Anda.',
      'user.change_pw_title': 'Ubah Kata Sandi',
      'user.current_pw': 'Kata Sandi Saat Ini',
      'user.new_pw': 'Kata Sandi Baru',
      'user.update_pw_btn': 'Perbarui Kata Sandi',
      'user.lang_pref_title': 'Preferensi Bahasa Antarmuka',
      'user.danger_zone': 'Zona Bahaya Akun',
      'user.danger_desc': 'Tindakan autentikasi dan penutupan akun permanen (simulasi frontend).',
      'user.logout_session': 'Keluar dari Sesi Ini',
      'user.delete_account': 'Hapus Akun ARAHLOCAL',

      // Bookings (/bookings & /booking/{id})
      'bookings.title': 'Riwayat Pemesanan Saya',
      'bookings.subtitle': 'Pantau status reservasi aktif, unduh ringkasan pembayaran simulasi, atau berikan ulasan untuk perjalanan yang telah selesai.',
      'bookings.filter_all': 'Semua',
      'bookings.filter_pending': 'Menunggu',
      'bookings.filter_confirmed': 'Dikonfirmasi',
      'bookings.filter_completed': 'Selesai',
      'bookings.filter_cancelled': 'Dibatalkan',
      'bookings.cancel_btn': 'Batalkan Reservasi',
      'bookings.review_btn': 'Beri Ulasan',
      'bookings.rebook_btn': 'Pesan Lagi',
      'checkout.title': 'Pemesanan & Simulasi Pembayaran',
      'checkout.step_1': '1. Pilih Jadwal & Detail',
      'checkout.step_2': '2. Simulasi Pembayaran',
      'checkout.step_3': '3. Konfirmasi Booking',
      'checkout.continue_payment': 'Lanjutkan ke Pembayaran',
      'checkout.pay_now': 'Konfirmasi Pembayaran (Simulasi)',
      'checkout.timezone_note': 'Zona Waktu Destinasi',
      'checkout.cancel_policy': 'Kebijakan Pembatalan: Gratis pembatalan hingga 48 jam sebelum tur dimulai (refund 100%). Pembatalan 24–48 jam sebelum jadwal mendapat refund 50%.',
      'checkout.confirmed_title': 'Booking Berhasil Dikonfirmasi!',
      'checkout.confirmed_desc': 'Reservasi simulasi Anda telah tercatat. Anda dapat memantau detailnya di halaman Riwayat Booking atau langsung chat dengan pemandu.',

      // Dashboards
      'dash.guide_title': 'Dashboard Tour Guide',
      'dash.admin_title': 'Dashboard Administrator',
      'dash.menu_overview': 'Dashboard',
      'dash.menu_profile': 'Profil Saya',
      'dash.menu_availability': 'Ketersediaan Jadwal',
      'dash.menu_bookings': 'Manajemen Booking',
      'dash.menu_reviews': 'Ulasan & Rating',
      'dash.menu_messages': 'Pesan',
      'dash.menu_notifications': 'Notifikasi',
      'dash.menu_settings': 'Pengaturan Akun',
      'dash.admin_users': 'Manajemen Pengguna',
      'dash.admin_verify': 'Verifikasi Tour Guide',
      'dash.admin_guides': 'Manajemen Tour Guide',
      'dash.admin_bookings': 'Manajemen Booking',
      'dash.admin_tx': 'Manajemen Transaksi',
      'dash.admin_reports': 'Laporan & Keluhan',

      // Footer
      'footer.tagline': 'Platform marketplace pemandu wisata lokal terverifikasi di Indonesia. Jelajahi Nusantara dengan lebih dekat, aman, dan bermakna.',
      'footer.explore': 'Jelajahi',
      'footer.company': 'Perusahaan & Bantuan',
      'footer.portals': 'Akses Cepat & Demo',
      'footer.rights': '© 2026 ARAHLOCAL — Tugas Besar Pemrograman Web Kelompok 7 (Telkom University). Frontend Simulation.',
    },

    en: {
      // Navigation & Common
      'nav.home': 'Home',
      'nav.find_guide': 'Find a Guide',
      'nav.about': 'About Us',
      'nav.bookings': 'Booking History',
      'nav.profile': 'My Profile',
      'nav.guide_dash': 'Guide Dashboard',
      'nav.admin_dash': 'Admin Dashboard',
      'nav.sign_in': 'Sign In',
      'nav.sign_up': 'Sign Up',
      'nav.logout': 'Log Out',
      'nav.notifications': 'Notifications',
      'nav.mark_all_read': 'Mark all read',
      'nav.support': 'Help Center',
      'nav.back_home': 'Back to Home',
      'nav.demo_portals': 'Demo Portals',

      // Common actions & labels
      'common.search': 'Search',
      'common.view_profile': 'View Profile',
      'common.book_now': 'Book Guide',
      'common.chat_guide': 'Chat with Guide',
      'common.save': 'Save Changes',
      'common.cancel': 'Cancel',
      'common.close': 'Close',
      'common.confirm': 'Confirm',
      'common.submit': 'Submit',
      'common.detail': 'View Details',
      'common.per_hour': '/hr',
      'common.hourly_rate': 'Hourly Rate',
      'common.verified': 'Verified',
      'common.all': 'All',
      'common.reset_filters': 'Reset Filters',
      'common.hours': 'hrs',
      'common.guests': 'guests',
      'common.reviews': 'reviews',
      'common.tours': 'tours',
      'common.available': 'Available',
      'common.booked': 'Booked',
      'common.unavailable': 'Unavailable',
      'common.simulation_note': 'Frontend Simulation — Data is stored locally in your browser (localStorage) and not connected to a live database or external service.',

      // Booking Statuses
      'status.pending': 'Pending',
      'status.confirmed': 'Confirmed',
      'status.completed': 'Completed',
      'status.cancelled': 'Cancelled',
      'payment.paid': 'Paid (Escrow Simulation)',
      'payment.pending': 'Awaiting Payment',
      'payment.refunded': 'Refunded',

      // Homepage Hero
      'hero.badge': 'Authentic Indonesian Travel Experience • Bilingual Guides (ID/EN)',
      'hero.title': 'Discover Indonesia Through the Eyes of Passionate Local Guides.',
      'hero.subtitle': 'Skip the tourist traps. Connect with verified, friendly local storytellers, marine captains, and cultural guides across Indonesia.',
      'hero.trust_1': '100% Verified Local Guides',
      'hero.trust_2': 'Transparent Booking Simulation',
      'hero.trust_3': 'Flexible Dates & Direct Chat',
      'hero.trust_4': '4.9/5 Rating (10,000+ Reviews)',
      'hero.live_badge': 'Active Now in Bali',
      'hero.search_dest_label': 'Destination / Region',
      'hero.search_dest_ph': 'Bali, Yogyakarta, Labuan Bajo...',
      'hero.search_date_label': 'Travel Dates',
      'hero.search_guests_label': 'Party Size',
      'hero.search_cta': 'Find Guides',
      'hero.trending_label': 'Trending Explorations:',

      // Homepage Sections
      'home.dest_eyebrow': 'Indonesian Archipelago',
      'home.dest_title': 'Popular Destinations in Indonesia',
      'home.dest_subtitle': 'Pick your destination island or city and connect with certified local guides who know every hidden story.',
      'home.dest_view_all': 'Explore All Guides',
      'home.guides_eyebrow': 'Top Rated Locals',
      'home.guides_title': 'Featured Tour Guides',
      'home.guides_subtitle': 'Certified local experts with transparent hourly rates, multilingual skills, and verified traveler reviews.',
      'home.why_eyebrow': 'Why ARAHLOCAL',
      'home.why_title': 'Why Thousands Trust ARAHLOCAL',
      'home.why_subtitle': 'We bring complete safety and genuine local enrichment to your Indonesian journey—built with respect for host communities.',
      'home.why_1_title': '100% Verified Local Guides',
      'home.why_1_desc': 'Every guide undergoes identity checks, official tourism license review, and careful profile curation before going live.',
      'home.why_2_title': 'Direct Bilingual Communication',
      'home.why_2_desc': 'Message guides freely to customize pickup points, pace, and cultural interests in Bahasa Indonesia or English.',
      'home.why_3_title': 'Transparent Hourly Rates',
      'home.why_3_desc': 'Compare clear hourly pricing with upfront cost breakdowns and zero hidden souvenir detours.',
      'home.why_4_title': 'Sustainable Local Tourism',
      'home.why_4_desc': 'Empower local communities, cultural preservation, and responsible nature exploration across Indonesia.',
      'home.how_eyebrow': 'Effortless Journey',
      'home.how_title': 'How ARAHLOCAL Works',
      'home.how_subtitle': 'Connect with verified local experts in three uncomplicated steps.',
      'home.how_1_title': 'Discover & Compare',
      'home.how_1_desc': 'Browse verified local storytellers by island, activity style, language proficiency, rating, and hourly rate.',
      'home.how_2_title': 'Chat & Customize Schedule',
      'home.how_2_desc': 'Check live availability slots, message your guide, and choose your preferred date, start time, and duration.',
      'home.how_3_title': 'Explore Authentically',
      'home.how_3_desc': 'Complete the booking simulation, meet your friendly local host, and experience Indonesia like an insider.',
      'home.testi_eyebrow': 'Heartfelt Memories',
      'home.testi_title': 'Stories from Fellow Explorers',
      'home.cta_traveler_badge': 'For Curious Travelers',
      'home.cta_traveler_title': 'Ready for an Unforgettable Indonesian Journey?',
      'home.cta_traveler_desc': 'Connect with friendly local guides today and explore authentic hidden gems with total peace of mind.',
      'home.cta_traveler_btn': 'Start Exploring Guides',
      'home.cta_guide_badge': 'For Local Guides',
      'home.cta_guide_title': 'Are You a Passionate Indonesian Guide?',
      'home.cta_guide_desc': 'Join certified local guides, set your own hourly rates and schedule, and share your culture with travelers worldwide.',
      'home.cta_guide_btn': 'Apply as a Guide',

      // Find a Guide (/guides)
      'guides.eyebrow': 'Certified Guides & Cultural Custodians',
      'guides.title': 'Explore Verified Local Guides Across Indonesia',
      'guides.subtitle': 'Connect directly with cultural storytellers, mountain leaders, marine captains, and culinary experts.',
      'guides.filter_title': 'Filter Guides',
      'guides.filter_location': 'Location / Destination',
      'guides.filter_price': 'Max Hourly Rate (IDR)',
      'guides.filter_gender': 'Gender Preference',
      'guides.gender_all': 'All',
      'guides.gender_male': 'Male',
      'guides.gender_female': 'Female',
      'guides.filter_lang': 'Spoken Languages',
      'guides.filter_interest': 'Travel Interests',
      'guides.filter_rating': 'Minimum Rating',
      'guides.filter_verified': 'Verified Guides Only',
      'guides.sort_label': 'Sort by:',
      'guides.sort_rating': 'Highest Rating',
      'guides.sort_price_asc': 'Lowest Price',
      'guides.sort_price_desc': 'Highest Price',
      'guides.showing': 'Showing',
      'guides.of': 'of',
      'guides.guides_unit': 'guides',
      'guides.empty_title': 'No guides match your current filters',
      'guides.empty_desc': 'Try adjusting your search keywords, widening the hourly rate range, or resetting filters.',
      'guides.concierge_title': 'Need a Custom Guide?',
      'guides.concierge_desc': 'Our local support team can help recommend a certified guide tailored to your travel goals.',
      'guides.concierge_btn': 'Contact Help Center',

      // Guide Profile (/guides/{id})
      'profile_guide.about': 'About Guide & Philosophy',
      'profile_guide.gallery': 'Visual Field Journal',
      'profile_guide.licenses': 'Licenses, Safety & Qualifications',
      'profile_guide.inclusions': 'Transparent Inclusions & Boundaries',
      'profile_guide.included': 'Included in Service',
      'profile_guide.not_included': 'Not Included (Paid On-Site)',
      'profile_guide.schedule': 'Weekly Schedule & Availability',
      'profile_guide.reviews': 'Traveler Reviews & Stories',
      'profile_guide.similar': 'Similar Certified Guides',
      'profile_guide.book_panel_rate': 'Standard Guide Honorarium',
      'profile_guide.select_date': 'Expedition Date',
      'profile_guide.duration_slot': 'Duration & Time Slot',
      'profile_guide.party_size': 'Party Size',
      'profile_guide.addon_transport': 'Add Private AC Vehicle + Fuel (+Rp 400,000/day)',
      'profile_guide.guide_fee': 'Guide Honorarium',
      'profile_guide.platform_fee': 'Platform Service Fee (5%)',
      'profile_guide.addon_fee': 'Transport Add-on',
      'profile_guide.total_estimate': 'Estimated Total',
      'profile_guide.response_time': 'Average response time',
      'profile_guide.experience': 'Experience',
      'profile_guide.years': 'years',
      'profile_guide.service_area': 'Service Area',
      'profile_guide.specialties': 'Specialties & Interests',
      'profile_guide.languages': 'Languages',
      'profile_guide.share': 'Share',
      'profile_guide.save': 'Save',
      'profile_guide.saved': 'Saved',

      // About Us (/about)
      'about.eyebrow': 'About ARAHLOCAL',
      'about.title': 'Connecting Global Travelers with Authentic Indonesian Stories',
      'about.subtitle': 'ARAHLOCAL was created from the belief that the best journeys are not just about seeing places, but understanding them with locals who love their home.',
      'about.story_title': 'The Story Behind ARAHLOCAL',
      'about.story_p1': 'Indonesia spans over 17,000 islands rich in living culture, heritage, cuisine, and breathtaking nature. Yet domestic and international travelers often struggle to find transparent, verified local guides who match their language and interests.',
      'about.story_p2': 'ARAHLOCAL bridges this gap as a modern web marketplace where travelers compare guide profiles, hourly rates, availability calendars, and booking simulations in one trustworthy platform.',
      'about.vision_title': 'Our Vision',
      'about.vision_desc': 'To become Indonesia’s leading local tour guide marketplace that champions authentic, safe, inclusive, and sustainable travel.',
      'about.mission_title': 'Our Mission',
      'about.mission_1': 'Make discovering and booking verified local guides effortless by destination, language, and travel interest.',
      'about.mission_2': 'Empower Indonesian local guides with verified credibility and fair, transparent hourly rates.',
      'about.mission_3': 'Build lasting trust through verified reviews, dynamic scheduling, and responsive customer support.',

      // Auth (/login, /register)
      'auth.tab_login': 'Sign In',
      'auth.tab_register': 'Sign Up',
      'auth.login_title': 'Welcome Back',
      'auth.login_subtitle': 'Continue your Indonesian adventure by signing in to your personal account.',
      'auth.email': 'Email Address',
      'auth.password': 'Password',
      'auth.confirm_password': 'Confirm Password',
      'auth.full_name': 'Full Name',
      'auth.remember_me': 'Remember me on this device',
      'auth.forgot_pw': 'Forgot Password?',
      'auth.login_btn': 'Sign In to Account',
      'auth.or_continue': 'OR CONTINUE WITH',
      'auth.google_btn': 'Continue with Google (UI Simulation)',
      'auth.no_account': 'Don’t have an account yet?',
      'auth.have_account': 'Already have an account?',
      'auth.register_title': 'Create New Account',
      'auth.register_subtitle': 'Sign up now to book authentic local tours or join as a certified Indonesian guide.',
      'auth.role_label': 'Register As',
      'auth.role_traveler': 'Traveler',
      'auth.role_guide': 'Local Tour Guide',
      'auth.pw_rule_len': 'Min 8 chars',
      'auth.pw_rule_upper': 'Uppercase (A-Z)',
      'auth.pw_rule_num': 'Number (0-9)',
      'auth.agree_terms': 'I agree to the ARAHLOCAL Terms & Conditions and Privacy Policy.',
      'auth.register_btn': 'Create Account Now',
      'auth.google_reg_btn': 'Sign Up with Google (UI Simulation)',

      // User Profile (/profile)
      'user.member_since': 'Member since',
      'user.edit_profile': 'Edit Profile',
      'user.stat_total': 'Total Bookings',
      'user.stat_upcoming': 'Upcoming Trips',
      'user.stat_completed': 'Completed Trips',
      'user.stat_favorites': 'Favorite Guides',
      'user.tab_personal': 'Personal Information',
      'user.tab_bookings': 'Booking History',
      'user.tab_security': 'Account & Security',
      'user.personal_title': 'Personal Information',
      'user.personal_desc': 'Manage your identity details so local guides can welcome you comfortably.',
      'user.phone': 'Phone Number / WhatsApp',
      'user.birth_date': 'Date of Birth',
      'user.city': 'Home City',
      'user.languages': 'Spoken Languages',
      'user.bio': 'Short Traveler Bio',
      'user.security_title': 'Account & Security Settings',
      'user.security_desc': 'Configure password security, interface language preferences, and account controls.',
      'user.change_pw_title': 'Change Password',
      'user.current_pw': 'Current Password',
      'user.new_pw': 'New Password',
      'user.update_pw_btn': 'Update Password',
      'user.lang_pref_title': 'Interface Language Preference',
      'user.danger_zone': 'Account Danger Zone',
      'user.danger_desc': 'Session authentication and permanent account closure actions (frontend simulation).',
      'user.logout_session': 'Sign Out of This Session',
      'user.delete_account': 'Delete ARAHLOCAL Account',

      // Bookings (/bookings & /booking/{id})
      'bookings.title': 'My Booking History',
      'bookings.subtitle': 'Track active reservations, inspect simulated payment summaries, or review completed tours.',
      'bookings.filter_all': 'All',
      'bookings.filter_pending': 'Pending',
      'bookings.filter_confirmed': 'Confirmed',
      'bookings.filter_completed': 'Completed',
      'bookings.filter_cancelled': 'Cancelled',
      'bookings.cancel_btn': 'Cancel Booking',
      'bookings.review_btn': 'Write Review',
      'bookings.rebook_btn': 'Book Again',
      'checkout.title': 'Booking & Payment Simulation',
      'checkout.step_1': '1. Schedule & Details',
      'checkout.step_2': '2. Payment Simulation',
      'checkout.step_3': '3. Booking Confirmation',
      'checkout.continue_payment': 'Continue to Payment',
      'checkout.pay_now': 'Confirm Payment (Simulation)',
      'checkout.timezone_note': 'Destination Timezone',
      'checkout.cancel_policy': 'Cancellation Policy: Free cancellation up to 48 hours before tour start (100% refund). Cancellations 24–48 hours prior receive a 50% refund.',
      'checkout.confirmed_title': 'Booking Successfully Confirmed!',
      'checkout.confirmed_desc': 'Your simulated reservation has been recorded. View details anytime in Booking History or chat directly with your guide.',

      // Dashboards
      'dash.guide_title': 'Tour Guide Dashboard',
      'dash.admin_title': 'Administrator Dashboard',
      'dash.menu_overview': 'Dashboard',
      'dash.menu_profile': 'My Profile',
      'dash.menu_availability': 'Availability',
      'dash.menu_bookings': 'Booking Management',
      'dash.menu_reviews': 'Reviews',
      'dash.menu_messages': 'Messages',
      'dash.menu_notifications': 'Notifications',
      'dash.menu_settings': 'Account Settings',
      'dash.admin_users': 'User Management',
      'dash.admin_verify': 'Tour Guide Verification',
      'dash.admin_guides': 'Tour Guide Management',
      'dash.admin_bookings': 'Booking Management',
      'dash.admin_tx': 'Transaction Management',
      'dash.admin_reports': 'Reports & Complaints',

      // Footer
      'footer.tagline': 'Indonesia’s verified local tour guide marketplace. Explore the archipelago safely, authentically, and meaningfully.',
      'footer.explore': 'Explore',
      'footer.company': 'Company & Support',
      'footer.portals': 'Quick Access & Demo',
      'footer.rights': '© 2026 ARAHLOCAL — Web Programming Final Project Group 7 (Telkom University). Frontend Simulation.',
    }
  };

  function getLanguage() {
    try {
      const saved = localStorage.getItem(STORAGE_KEY);
      if (saved === 'id' || saved === 'en') return saved;
    } catch (e) {}
    return 'id'; // DEFAULT WAJIB BAHASA INDONESIA
  }

  function t(key) {
    const lang = getLanguage();
    return (DICTIONARY[lang] && DICTIONARY[lang][key]) || (DICTIONARY.id && DICTIONARY.id[key]) || key;
  }

  function pick(bilingualObj) {
    if (!bilingualObj) return '';
    if (typeof bilingualObj === 'string') return bilingualObj;
    const lang = getLanguage();
    return bilingualObj[lang] || bilingualObj.id || bilingualObj.en || '';
  }

  function applyTranslations() {
    const lang = getLanguage();
    document.documentElement.setAttribute('lang', lang);

    document.querySelectorAll('[data-i18n]').forEach(function (el) {
      const key = el.getAttribute('data-i18n');
      const val = t(key);
      if (val && val !== key) {
        el.textContent = val;
      }
    });

    document.querySelectorAll('[data-i18n-placeholder]').forEach(function (el) {
      const key = el.getAttribute('data-i18n-placeholder');
      const val = t(key);
      if (val && val !== key) {
        el.setAttribute('placeholder', val);
      }
    });

    document.querySelectorAll('[data-i18n-title]').forEach(function (el) {
      const key = el.getAttribute('data-i18n-title');
      const val = t(key);
      if (val && val !== key) {
        el.setAttribute('title', val);
      }
    });

    document.querySelectorAll('.al-lang-btn').forEach(function (btn) {
      btn.classList.toggle('active', btn.getAttribute('data-lang') === lang);
    });
  }

  function setLanguage(lang) {
    if (lang !== 'id' && lang !== 'en') return;
    try {
      localStorage.setItem(STORAGE_KEY, lang);
    } catch (e) {}
    applyTranslations();
    window.dispatchEvent(new CustomEvent('arahlocal:langchange', { detail: { lang: lang } }));
  }

  window.ArahLocalI18n = {
    getLanguage: getLanguage,
    setLanguage: setLanguage,
    t: t,
    pick: pick,
    applyTranslations: applyTranslations,
    DICTIONARY: DICTIONARY
  };

  document.addEventListener('DOMContentLoaded', function () {
    applyTranslations();
    document.addEventListener('click', function (e) {
      const btn = e.target.closest('.al-lang-btn');
      if (btn) {
        setLanguage(btn.getAttribute('data-lang'));
      }
    });
  });
})(window);
