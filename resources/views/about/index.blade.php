@extends('layouts.app')

@section('title', 'Tentang Kami — ARAHLOCAL')

@section('content')
<!-- Hero About -->
<section class="bg-al-cream py-5 border-bottom border-al">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6">
        <div class="al-eyebrow"><i class="bi bi-compass"></i><span data-i18n="about.eyebrow">Tentang ARAHLOCAL</span></div>
        <h1 class="display-6 fw-bold text-al-primary mb-3" data-i18n="about.title">Menghubungkan Wisatawan Dunia dengan Cerita Asli Indonesia</h1>
        <p class="text-al-muted mb-4" data-i18n="about.subtitle">
          ARAHLOCAL lahir dari keyakinan bahwa perjalanan terbaik bukan sekadar melihat tempat baru, melainkan memahaminya bersama warga lokal yang mencintai tanah kelahirannya.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ url('/guides') }}" class="btn btn-al-primary" data-i18n="home.cta_traveler_btn">Mulai Jelajahi Pemandu</a>
          <a href="{{ url('/guides') }}" class="btn btn-al-outline">
    Lihat Profil Pemandu
</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="row g-3">
          <div class="col-6">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/10/Borobudur_in_the_Afternoon.jpg/960px-Borobudur_in_the_Afternoon.jpg" alt="Yogyakarta" class="w-100 rounded-4 shadow-sm" style="height:220px;object-fit:cover;">
          </div>
          <div class="col-6">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a7/Pulau_Piaynemo%2C_Raja_Ampat.jpg/960px-Pulau_Piaynemo%2C_Raja_Ampat.jpg" alt="Raja Ampat" class="w-100 rounded-4 shadow-sm mt-4" style="height:220px;object-fit:cover;">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Cerita, Visi & Misi -->
<section class="al-section bg-white">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-lg-6">
        <h2 class="h3 text-al-primary mb-3" data-i18n="about.story_title">Cerita di Balik ARAHLOCAL</h2>
        <p class="text-al-muted" data-i18n="about.story_p1">
          Indonesia memiliki lebih dari 17.000 pulau dengan keragaman budaya, sejarah, kuliner, dan alam yang luar biasa. Namun, wisatawan domestik maupun mancanegara kerap kesulitan menemukan pemandu lokal yang transparan, terverifikasi, dan sesuai dengan minat serta bahasa mereka.
        </p>
        <p class="text-al-muted mb-0" data-i18n="about.story_p2">
          ARAHLOCAL hadir sebagai marketplace jasa tour guide lokal berbasis web yang memudahkan perbandingan profil pemandu, transparansi tarif per jam, kalender ketersediaan, serta simulasi pemesanan dalam satu ekosistem modern yang ramah pengguna.
        </p>
      </div>
      <div class="col-lg-6">
        <div class="al-card p-4 bg-al-cream-soft mb-3">
          <h5 class="text-al-primary mb-2"><i class="bi bi-eye me-2"></i><span data-i18n="about.vision_title">Visi Kami</span></h5>
          <p class="small text-al-muted mb-0" data-i18n="about.vision_desc">Menjadi platform marketplace pemandu wisata lokal terdepan di Indonesia yang mendorong pariwisata autentik, aman, inklusif, dan berkelanjutan.</p>
        </div>
        <div class="al-card p-4">
          <h5 class="text-al-primary mb-2"><i class="bi bi-bullseye me-2"></i><span data-i18n="about.mission_title">Misi Kami</span></h5>
          <ul class="small text-al-muted mb-0 d-flex flex-column gap-2 ps-3">
            <li data-i18n="about.mission_1">Mempermudah wisatawan menemukan dan memesan pemandu lokal sesuai destinasi, bahasa, dan minat.</li>
            <li data-i18n="about.mission_2">Memberdayakan pemandu wisata lokal melalui profil terverifikasi dan tarif yang adil serta transparan.</li>
            <li data-i18n="about.mission_3">Membangun kepercayaan melalui sistem ulasan terverifikasi, jadwal dinamis, dan layanan bantuan responsif.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Why Thousands Trust ARAHLOCAL (Sesuai Proposal hal. 29) -->
<section class="al-section bg-al-cream">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:660px;">
      <h2 class="al-section-title" data-i18n="home.why_title">Mengapa Ribuan Wisatawan Memilih ARAHLOCAL</h2>
      <p class="text-al-muted mb-0" data-i18n="home.why_subtitle">Kami menghadirkan kenyamanan, keamanan, dan pengalaman lokal yang otentik dengan menghormati komunitas tuan rumah.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="al-card p-4 h-100">
          <div class="al-kpi-icon mb-3"><i class="bi bi-shield-check"></i></div>
          <h5 class="fs-6 text-al-primary" data-i18n="home.why_1_title">100% Pemandu Lokal Terverifikasi</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.why_1_desc">Setiap pemandu melalui pemeriksaan identitas, verifikasi lisensi HPI/kompetensi, serta kurasi profil sebelum aktif.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="al-card p-4 h-100">
          <div class="al-kpi-icon mb-3"><i class="bi bi-translate"></i></div>
          <h5 class="fs-6 text-al-primary" data-i18n="home.why_2_title">Komunikasi Bilingual Langsung</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.why_2_desc">Diskusikan rute, kebutuhan khusus, dan titik temu langsung dengan pemandu dalam Bahasa Indonesia maupun Inggris.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="al-card p-4 h-100">
          <div class="al-kpi-icon mb-3"><i class="bi bi-wallet2"></i></div>
          <h5 class="fs-6 text-al-primary" data-i18n="home.why_3_title">Tarif Transparan per Jam</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.why_3_desc">Bandingkan tarif per jam dengan rincian biaya yang jelas tanpa biaya tersembunyi sebelum melakukan pemesanan.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="al-card p-4 h-100">
          <div class="al-kpi-icon mb-3"><i class="bi bi-tree"></i></div>
          <h5 class="fs-6 text-al-primary" data-i18n="home.why_4_title">Pariwisata Berkelanjutan</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.why_4_desc">Mendukung ekonomi kreatif lokal dan pelestarian budaya serta ekosistem alam di berbagai destinasi Indonesia.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How It Works & CTA -->
<section class="al-section bg-white">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:600px;">
      <div class="al-eyebrow" data-i18n="home.how_eyebrow">Langkah Mudah</div>
      <h2 class="al-section-title" data-i18n="home.how_title">Cara Kerja ARAHLOCAL</h2>
    </div>
    <div class="row g-4 mb-5">
      <div class="col-md-4"><div class="al-step-card"><div class="al-step-num">01</div><h5 class="text-al-primary" data-i18n="home.how_1_title">Cari &amp; Bandingkan</h5><p class="small text-al-muted mb-0" data-i18n="home.how_1_desc">Telusuri pemandu terverifikasi berdasarkan destinasi, bahasa, minat wisata, rating, dan tarif per jam.</p></div></div>
      <div class="col-md-4"><div class="al-step-card"><div class="al-step-num">02</div><h5 class="text-al-primary" data-i18n="home.how_2_title">Chat &amp; Sesuaikan Jadwal</h5><p class="small text-al-muted mb-0" data-i18n="home.how_2_desc">Periksa kalender ketersediaan, diskusikan itinerary, lalu pilih tanggal, jam, serta durasi tur sesuai rencana.</p></div></div>
      <div class="col-md-4"><div class="al-step-card"><div class="al-step-num">03</div><h5 class="text-al-primary" data-i18n="home.how_3_title">Jelajahi Secara Autentik</h5><p class="small text-al-muted mb-0" data-i18n="home.how_3_desc">Selesaikan simulasi pemesanan, temui pemandu lokalmu, dan nikmati pengalaman wisata Indonesia yang berkesan.</p></div></div>
    </div>

    <div class="row g-4">
      <div class="col-lg-6">
        <div class="al-cta-traveler">
          <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-3 py-2 mb-3" data-i18n="home.cta_traveler_badge">Untuk Wisatawan</span>
          <h3 class="text-white mb-2" data-i18n="home.cta_traveler_title">Siap Memulai Perjalanan Indonesia yang Tak Terlupakan?</h3>
          <p class="text-white-50 mb-4" data-i18n="home.cta_traveler_desc">Temukan pemandu lokal ramah hari ini dan jelajahi pesona tersembunyi Nusantara dengan lebih tenang.</p>
          <a href="{{ url('/guides') }}" class="btn btn-light fw-bold text-al-primary px-4"><span data-i18n="home.cta_traveler_btn">Mulai Jelajahi Pemandu</span> <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="al-cta-guide">
          <span class="al-badge al-badge-verified mb-3" data-i18n="home.cta_guide_badge">Untuk Pemandu Lokal</span>
          <h3 class="text-al-primary mb-2" data-i18n="home.cta_guide_title">Apakah Anda Pemandu Wisata Lokal Indonesia?</h3>
          <p class="text-al-muted mb-4" data-i18n="home.cta_guide_desc">Bergabung bersama ratusan pemandu bersertifikat, atur tarif dan jadwal sendiri, dan bagikan budaya daerahmu ke wisatawan dunia.</p>
          <a href="{{ url('/guides') }}" class="btn btn-al-primary px-4"><span>Lihat Profil Pemandu</span><i class="bi bi-arrow-right ms-1"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
