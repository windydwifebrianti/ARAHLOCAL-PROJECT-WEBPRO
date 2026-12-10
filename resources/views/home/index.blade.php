@extends('layouts.app')

@section('title', 'ARAHLOCAL — Temukan Indonesia Lewat Mata Pemandu Lokal')

@section('content')
<!-- HERO SECTION (Sesuai Proposal hal. 22) -->
<section class="al-hero">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-lg-6">
        <h1 class="al-hero-title" data-i18n="hero.title">Temukan Indonesia Lewat Mata Pemandu Lokal.</h1>
        <p class="al-hero-desc" data-i18n="hero.subtitle">
          Jelajahi destinasi, kenali budaya, dan nikmati perjalanan yang lebih personal bersama pemandu wisata lokal terverifikasi di seluruh Indonesia.
        </p>
      </div>

      <!-- Hero Editorial Photo Card -->
      <div class="col-lg-6">
        <div class="al-hero-visual">
          <img src="{{ asset('images/destinations/hero-bali-ubud.jpg') }}" alt="Pemandu lokal ARAHLOCAL di terasering Ubud Bali">
          <div class="al-hero-live-badge">
            <span class="al-live-dot"></span>
            <span data-i18n="hero.live_badge">Aktif</span>
          </div>
          <a href="{{ url('/guides/1') }}" class="al-hero-guide-float text-decoration-none text-dark">
            <div class="d-flex align-items-center gap-3">
              <img src="{{ asset('images/guides/guide-wayan.jpg') }}" alt="I Wayan Sudarma">
              <div>
                <div class="fw-bold text-al-primary">I Wayan Sudarma <i class="bi bi-patch-check-fill ms-1"></i></div>
                <div class="small text-al-muted">HPI Certified Ubud Naturalist</div>
              </div>
            </div>
            <div class="text-end">
              <div class="fw-bold text-al-primary"><i class="bi bi-star-fill al-rating-star me-1"></i>4.98</div>
              <div class="small text-al-muted">140+ <span data-i18n="common.tours">tur</span></div>
            </div>
          </a>
        </div>
      </div>
    </div>

    <!-- FLOATING SEARCH BAR CARD -->
    <div class="al-search-card mt-4">
      <form id="alHomeSearchForm" action="{{ url('/guides') }}" method="GET" class="row g-2 align-items-stretch">
        <div class="col-lg-4 col-md-6">
          <div class="al-search-field">
            <label for="homeDestInput"><i class="bi bi-geo-alt me-1 text-al-primary"></i><span data-i18n="hero.search_dest_label">Destinasi / Kawasan</span></label>
            <input type="text" id="homeDestInput" name="dest" data-i18n-placeholder="hero.search_dest_ph" placeholder="Bali, Yogyakarta, Labuan Bajo..." list="alDestSuggestions">
            <datalist id="alDestSuggestions">
              <option value="Bali">
              <option value="Ubud">
              <option value="Yogyakarta">
              <option value="Labuan Bajo">
              <option value="Gunung Bromo">
              <option value="Raja Ampat">
              <option value="Lombok">
              <option value="Danau Toba">
            </datalist>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="al-search-field">
            <label for="homeDateInput"><i class="bi bi-calendar-event me-1 text-al-primary"></i><span data-i18n="hero.search_date_label">Tanggal Perjalanan</span></label>
            <input type="date" id="homeDateInput" name="date" value="2026-12-12">
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <div class="al-search-field">
            <label for="homeGuestsSelect"><i class="bi bi-people me-1 text-al-primary"></i><span data-i18n="hero.search_guests_label">Jumlah Peserta</span></label>
            <select id="homeGuestsSelect" name="guests">
              <option value="1">1 Wisatawan (Solo)</option>
              <option value="2" selected>2 Wisatawan (Privat)</option>
              <option value="4">3–4 Wisatawan (Grup Kecil)</option>
              <option value="6">5+ Wisatawan (Keluarga)</option>
            </select>
          </div>
        </div>
        <div class="col-lg-2 col-md-6 d-grid">
          <button type="submit" class="btn btn-al-primary h-100 py-3">
            <span data-i18n="hero.search_cta">Cari Pemandu</span>
            <i class="bi bi-arrow-right"></i>
          </button>
        </div>
      </form>

      <!-- Trending Exploration Chips -->
      <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-2 border-top border-al">
        <span class="small fw-semibold text-al-muted me-1" data-i18n="hero.trending_label">Eksplorasi Populer:</span>
        <a href="{{ url('/guides?dest=Ubud') }}" class="al-trending-chip"><i class="bi bi-water text-al-secondary"></i>Ritual Melukat Ubud</a>
        <a href="{{ url('/guides?dest=Yogyakarta') }}" class="al-trending-chip"><i class="bi bi-bank text-al-secondary"></i>Borobudur &amp; Batik Jogja</a>
        <a href="{{ url('/guides?dest=Labuan Bajo') }}" class="al-trending-chip"><i class="bi bi-tsunami text-al-secondary"></i>Pulau Padar &amp; Komodo</a>
        <a href="{{ url('/guides?dest=Kintamani') }}" class="al-trending-chip"><i class="bi bi-sunrise text-al-secondary"></i>Sunrise Gunung Batur</a>
        <a href="{{ url('/guides?dest=Denpasar') }}" class="al-trending-chip"><i class="bi bi-cup-hot text-al-secondary"></i>Jelajah Kuliner Pasar Pagi</a>
      </div>
    </div>
  </div>
</section>

<!-- POPULAR DESTINATIONS -->
<section class="al-section bg-white">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
      <div>
        <div class="al-eyebrow" data-i18n="home.dest_eyebrow">Destinasi Nusantara</div>
        <h2 class="al-section-title" data-i18n="home.dest_title">Destinasi Populer di Indonesia</h2>
        <p class="al-section-subtitle mb-0" data-i18n="home.dest_subtitle">Pilih kota atau pulau tujuanmu dan temukan pemandu lokal berpengalaman yang memahami cerita di balik setiap tempat.</p>
      </div>
      <a href="{{ url('/guides') }}" class="btn btn-al-outline btn-sm align-self-start align-self-md-end">
        <span data-i18n="home.dest_view_all">Lihat Semua Pemandu</span> <i class="bi bi-arrow-right"></i>
      </a>
    </div>
    <div id="alHomeDestinations" class="row g-3 g-lg-4"></div>
  </div>
</section>

<!-- FEATURED TOUR GUIDES -->
<section class="al-section bg-al-cream-soft">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
      <div>
        <div class="al-eyebrow" data-i18n="home.guides_eyebrow">Pemandu Pilihan</div>
        <h2 class="al-section-title" data-i18n="home.guides_title">Pemandu Lokal Unggulan</h2>
        <p class="al-section-subtitle mb-0" data-i18n="home.guides_subtitle">Pemandu bersertifikat dengan ulasan terbaik, tarif transparan per jam, dan penguasaan bahasa asing.</p>
      </div>
      <a href="{{ url('/guides') }}" class="btn btn-al-primary btn-sm align-self-start align-self-md-end">
        <span data-i18n="nav.find_guide">Cari Pemandu</span> <i class="bi bi-arrow-right"></i>
      </a>
    </div>
    <div id="alHomeFeaturedGuides" class="row g-4"></div>
  </div>
</section>

<!-- WHY CHOOSE ARAHLOCAL (Sesuai Proposal hal. 29) -->
<section class="al-section bg-white">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:660px;">
      <div class="al-eyebrow" data-i18n="home.why_eyebrow">Keunggulan Kami</div>
      <h2 class="al-section-title" data-i18n="home.why_title">Mengapa Ribuan Wisatawan Memilih ARAHLOCAL</h2>
      <p class="text-al-muted mb-0" data-i18n="home.why_subtitle">Kami menghadirkan kenyamanan, keamanan, dan pengalaman lokal yang otentik dengan menghormati komunitas tuan rumah.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-3">
        <div class="al-card p-4 h-100">
          <div class="al-kpi-icon mb-3"><i class="bi bi-shield-check"></i></div>
          <h5 class="fs-6 text-al-primary mb-2" data-i18n="home.why_1_title">100% Pemandu Lokal Terverifikasi</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.why_1_desc">Setiap pemandu melalui pemeriksaan identitas, verifikasi lisensi HPI/kompetensi, serta kurasi profil sebelum aktif.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="al-card p-4 h-100">
          <div class="al-kpi-icon mb-3"><i class="bi bi-translate"></i></div>
          <h5 class="fs-6 text-al-primary mb-2" data-i18n="home.why_2_title">Komunikasi Bilingual Langsung</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.why_2_desc">Diskusikan rute, kebutuhan khusus, dan titik temu langsung dengan pemandu dalam Bahasa Indonesia maupun Inggris.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="al-card p-4 h-100">
          <div class="al-kpi-icon mb-3"><i class="bi bi-wallet2"></i></div>
          <h5 class="fs-6 text-al-primary mb-2" data-i18n="home.why_3_title">Tarif Transparan per Jam</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.why_3_desc">Bandingkan tarif per jam dengan rincian biaya yang jelas tanpa biaya tersembunyi sebelum melakukan pemesanan.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="al-card p-4 h-100">
          <div class="al-kpi-icon mb-3"><i class="bi bi-tree"></i></div>
          <h5 class="fs-6 text-al-primary mb-2" data-i18n="home.why_4_title">Pariwisata Berkelanjutan</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.why_4_desc">Mendukung ekonomi kreatif lokal dan pelestarian budaya serta ekosistem alam di berbagai destinasi Indonesia.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="al-section bg-al-cream">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:600px;">
      <div class="al-eyebrow" data-i18n="home.how_eyebrow">Langkah Mudah</div>
      <h2 class="al-section-title" data-i18n="home.how_title">Cara Kerja ARAHLOCAL</h2>
      <p class="text-al-muted mb-0" data-i18n="home.how_subtitle">Terhubung dengan pemandu lokal tepercaya hanya dalam tiga langkah sederhana.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="al-step-card">
          <div class="al-step-num">01</div>
          <h5 class="text-al-primary mb-2" data-i18n="home.how_1_title">Cari &amp; Bandingkan</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.how_1_desc">Telusuri pemandu terverifikasi berdasarkan destinasi, bahasa, minat wisata, rating, dan tarif per jam.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="al-step-card">
          <div class="al-step-num">02</div>
          <h5 class="text-al-primary mb-2" data-i18n="home.how_2_title">Chat &amp; Sesuaikan Jadwal</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.how_2_desc">Periksa kalender ketersediaan, diskusikan itinerary, lalu pilih tanggal, jam, serta durasi tur sesuai rencana.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="al-step-card">
          <div class="al-step-num">03</div>
          <h5 class="text-al-primary mb-2" data-i18n="home.how_3_title">Jelajahi Secara Autentik</h5>
          <p class="small text-al-muted mb-0" data-i18n="home.how_3_desc">Selesaikan simulasi pemesanan, temui pemandu lokalmu, dan nikmati pengalaman wisata Indonesia yang berkesan.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS & DUAL CTA (Sesuai Proposal hal. 29) -->
<section class="al-section bg-white">
  <div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
      <div>
        <div class="al-eyebrow" data-i18n="home.testi_eyebrow">Kisah Penjelajah</div>
        <h2 class="al-section-title mb-0" data-i18n="home.testi_title">Cerita dari Wisatawan ARAHLOCAL</h2>
      </div>
      <div class="fw-bold text-al-primary">
        <i class="bi bi-star-fill al-rating-star me-1"></i>4.9 / 5 <span class="text-al-muted fw-normal small">(10.000+ <span data-i18n="common.reviews">ulasan</span>)</span>
      </div>
    </div>

    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="al-card p-4 h-100 d-flex flex-column">
          <div class="al-rating-star mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
          <p class="small text-al-muted flex-grow-1">“Wayan membuat perjalanan Bali kami tak terlupakan. Kami melihat mata air suci dan terasering Subak yang tenang jauh dari keramaian turis.”</p>
          <div class="d-flex align-items-center gap-3 pt-3 border-top border-al">
            <img src="{{ asset('images/avatars/reviewer-sarah.jpg') }}" alt="Sarah Mitchell" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
            <div>
              <div class="fw-bold small">Sarah Mitchell</div>
              <div class="text-al-muted" style="font-size:12px;">Melbourne, Australia • Dipandu Wayan</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="al-card p-4 h-100 d-flex flex-column">
          <div class="al-rating-star mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
          <p class="small text-al-muted flex-grow-1">“Sebagai wisatawan lokal, saya takjub betapa dalamnya pengetahuan Mas Bima tentang sejarah relief Borobudur. Sangat edukatif dan menyenangkan!”</p>
          <div class="d-flex align-items-center gap-3 pt-3 border-top border-al">
            <img src="{{ asset('images/avatars/reviewer-rian.jpg') }}" alt="Rian & Annisa" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
            <div>
              <div class="fw-bold small">Rian &amp; Annisa</div>
              <div class="text-al-muted" style="font-size:12px;">Jakarta, Indonesia • Dipandu Bima</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="al-card p-4 h-100 d-flex flex-column">
          <div class="al-rating-star mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
          <p class="small text-al-muted flex-grow-1">“Kapten Rizal menjaga keluarga kami tetap aman dan nyaman di perairan Komodo. Pengetahuannya tentang arus laut dan spot manta luar biasa.”</p>
          <div class="d-flex align-items-center gap-3 pt-3 border-top border-al">
            <img src="{{ asset('images/avatars/reviewer-lucas.jpg') }}" alt="Lucas Becker" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
            <div>
              <div class="fw-bold small">Lucas Becker</div>
              <div class="text-al-muted" style="font-size:12px;">Hamburg, Jerman • Dipandu Rizal</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- DUAL CTA CARDS -->
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="al-cta-traveler d-flex flex-column justify-content-between">
          <div>
            <span class="badge bg-white bg-opacity-10 text-white rounded-pill px-3 py-2 mb-3" data-i18n="home.cta_traveler_badge">Untuk Wisatawan</span>
            <h3 class="text-white mb-2" data-i18n="home.cta_traveler_title">Siap Memulai Perjalanan Indonesia yang Tak Terlupakan?</h3>
            <p class="text-white-50 mb-4" data-i18n="home.cta_traveler_desc">Temukan pemandu lokal ramah hari ini dan jelajahi pesona tersembunyi Nusantara dengan lebih tenang.</p>
          </div>
          <div>
            <a href="{{ url('/guides') }}" class="btn btn-light fw-bold px-4 py-2 rounded-3 text-al-primary">
              <span data-i18n="home.cta_traveler_btn">Mulai Jelajahi Pemandu</span> <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="al-cta-guide d-flex flex-column justify-content-between">
          <div>
            <span class="al-badge al-badge-verified mb-3" data-i18n="home.cta_guide_badge">Untuk Pemandu Lokal</span>
            <h3 class="text-al-primary mb-2" data-i18n="home.cta_guide_title">Apakah Anda Pemandu Wisata Lokal Indonesia?</h3>
            <p class="text-al-muted mb-4" data-i18n="home.cta_guide_desc">Bergabung bersama ratusan pemandu bersertifikat, atur tarif dan jadwal sendiri, dan bagikan budaya daerahmu ke wisatawan dunia.</p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <a href="{{ url('/register?role=guide') }}" class="btn btn-al-primary px-4">
              <span data-i18n="home.cta_guide_btn">Daftar Sebagai Pemandu</span> <i class="bi bi-briefcase ms-1"></i>
            </a>
            <a href="{{ url('/guide/dashboard') }}" class="btn btn-al-outline px-3">
              <span data-i18n="nav.guide_dash">Dashboard Pemandu</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/home.js') }}"></script>
@endpush
