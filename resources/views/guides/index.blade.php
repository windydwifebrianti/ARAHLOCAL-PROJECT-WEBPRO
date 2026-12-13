@extends('layouts.app')

@section('title', 'Cari Pemandu Lokal — ARAHLOCAL')

@section('content')
<form id="alGuidesFilterForm" method="GET" action="{{ route('guides.index') }}">
<!-- Top Search Header (Sesuai Proposal hal. 24) -->
<section class="bg-al-cream border-bottom border-al py-4">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-2">
      <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}" data-i18n="nav.home">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page" data-i18n="nav.find_guide">Cari Pemandu</li>
      </ol>
    </nav>

    <div class="al-eyebrow mb-2">
      <i class="bi bi-patch-check-fill"></i>
      <span data-i18n="guides.eyebrow">Pemandu Resmi &amp; Penjaga Kearifan Lokal</span>
    </div>
    <h1 class="h2 text-al-primary mb-1" data-i18n="guides.title">Jelajahi Pemandu Lokal Terverifikasi di Indonesia</h1>
    <p class="text-al-muted mb-4" data-i18n="guides.subtitle">Terhubung langsung dengan pemandu budaya, alam, bahari, dan kuliner terbaik di berbagai penjuru Nusantara.</p>

    <!-- Search Bar -->
    <div class="al-search-card">
      <div class="row g-2 align-items-stretch">
        <div class="col-lg-10 col-md-9">
          <div class="al-search-field">
            <label for="filterKeyword"><i class="bi bi-search me-1 text-al-primary"></i><span data-i18n="hero.search_dest_label">Destinasi / Kawasan / Nama</span></label>
            <input type="text" id="filterKeyword" name="q" value="{{ request('q', request('dest')) }}" maxlength="100" placeholder="Bali, Ubud, Yogyakarta, Labuan Bajo, Wayan...">
          </div>
        </div>
        <div class="col-lg-2 col-md-3 d-grid">
          <button type="submit" class="btn btn-al-primary h-100">
            <i class="bi bi-search"></i>
            <span data-i18n="common.search">Cari</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Main Filter + Catalog Area -->
<section class="py-4 py-lg-5">
  <div class="container">
    <!-- Result Bar & Sort -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <button class="btn btn-al-outline btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#alFilterOffcanvas">
          <i class="bi bi-sliders"></i> <span data-i18n="guides.filter_title">Filter Pemandu</span>
        </button>
        <div class="small text-al-muted fw-medium" id="alResultCountText">
          @if($guides->total())
            Menampilkan {{ $guides->firstItem() }}–{{ $guides->lastItem() }} dari {{ $guides->total() }} pemandu
          @else
            Tidak ada pemandu ditemukan
          @endif
        </div>
      </div>

      <div class="d-flex align-items-center gap-2">
        <label for="sortGuidesSelect" class="small text-al-muted text-nowrap" data-i18n="guides.sort_label">Urutkan:</label>
        <select id="sortGuidesSelect" name="sort" class="al-select py-2 px-3" style="width:auto;min-width:190px;">
          <option value="rating_desc" @selected(request('sort', 'rating_desc') === 'rating_desc') data-i18n="guides.sort_rating">Rating Tertinggi</option>
          <option value="price_asc" @selected(request('sort') === 'price_asc') data-i18n="guides.sort_price_asc">Harga Terendah</option>
          <option value="price_desc" @selected(request('sort') === 'price_desc') data-i18n="guides.sort_price_desc">Harga Tertinggi</option>
        </select>
      </div>
    </div>

    <div class="row g-4">
      <!-- Filter Sidebar (Desktop + Offcanvas on Mobile) -->
      <div class="col-lg-3">
        <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="alFilterOffcanvas">
          <div class="offcanvas-header border-bottom border-al d-lg-none">
            <h5 class="offcanvas-title text-al-primary" data-i18n="guides.filter_title">Filter Pemandu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#alFilterOffcanvas"></button>
          </div>
          <div class="offcanvas-body p-3 p-lg-0 d-block">
            <div class="al-card p-4">
              <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-al">
                <h6 class="mb-0 text-al-primary"><i class="bi bi-funnel me-2"></i><span data-i18n="guides.filter_title">Filter Pemandu</span></h6>
                <a href="{{ route('guides.index') }}" id="alResetFiltersBtn" class="btn btn-link btn-sm p-0 text-al-secondary text-decoration-none" data-i18n="common.reset_filters">Reset Filter</a>
              </div>

              <!-- Lokasi -->
              <div class="mb-4">
                <label class="al-label" data-i18n="guides.filter_location">Lokasi / Destinasi</label>
                <div class="d-flex flex-column gap-2 small">
                  <label class="form-check"><input class="form-check-input js-filter-loc" type="checkbox" name="location[]" value="Bali" @checked(in_array('Bali', (array) request('location', []), true))> <span class="form-check-label">Bali (Ubud, Denpasar, Penida)</span></label>
                  <label class="form-check"><input class="form-check-input js-filter-loc" type="checkbox" name="location[]" value="Yogyakarta" @checked(in_array('Yogyakarta', (array) request('location', []), true))> <span class="form-check-label">Yogyakarta &amp; Borobudur</span></label>
                  <label class="form-check"><input class="form-check-input js-filter-loc" type="checkbox" name="location[]" value="Labuan Bajo" @checked(in_array('Labuan Bajo', (array) request('location', []), true))> <span class="form-check-label">Labuan Bajo &amp; Komodo</span></label>
                  <label class="form-check"><input class="form-check-input js-filter-loc" type="checkbox" name="location[]" value="Lombok" @checked(in_array('Lombok', (array) request('location', []), true))> <span class="form-check-label">Lombok &amp; Gili</span></label>
                  <label class="form-check"><input class="form-check-input js-filter-loc" type="checkbox" name="location[]" value="Danau Toba" @checked(in_array('Danau Toba', (array) request('location', []), true))> <span class="form-check-label">Danau Toba &amp; Samosir</span></label>
                </div>
              </div>

              <!-- Tarif per Jam -->
              <div class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="al-label mb-0" for="filterMaxRate" data-i18n="guides.filter_price">Tarif Maksimal per Jam</label>
                </div>
                <div class="small fw-bold text-al-primary mb-2" id="filterMaxRateLabel">Rp {{ number_format((int) request('max_rate', 350000), 0, ',', '.') }} /jam</div>
                <input type="range" class="form-range" id="filterMaxRate" name="max_rate" min="180000" max="350000" step="10000" value="{{ (int) request('max_rate', 350000) }}">
                <div class="d-flex justify-content-between text-al-muted" style="font-size:11px;">
                  <span>Rp 180rb</span><span>Rp 350rb</span>
                </div>
              </div>

              <!-- Gender -->
              <div class="mb-4">
                <label class="al-label" data-i18n="guides.filter_gender">Preferensi Gender</label>
                <input type="hidden" id="filterGender" name="gender" value="{{ request('gender', 'all') }}">
                <div class="btn-group w-100" role="group">
                  <button type="button" class="btn btn-sm {{ request('gender', 'all') === 'all' ? 'btn-al-primary' : 'btn-al-cream' }} js-filter-gender" data-gender="all" data-i18n="guides.gender_all">Semua</button>
                  <button type="button" class="btn btn-sm {{ request('gender') === 'male' ? 'btn-al-primary' : 'btn-al-cream' }} js-filter-gender" data-gender="male" data-i18n="guides.gender_male">Pria</button>
                  <button type="button" class="btn btn-sm {{ request('gender') === 'female' ? 'btn-al-primary' : 'btn-al-cream' }} js-filter-gender" data-gender="female" data-i18n="guides.gender_female">Wanita</button>
                </div>
              </div>

              {{-- TODO (Dina): filter Bahasa & Minat Wisata menunggu migration tabel
                   guide_languages / guide_specialties dari Windy (kolomnya belum ada di repo). --}}

              <!-- Rating Minimal -->
              <div class="mb-4">
                <label class="al-label" data-i18n="guides.filter_rating">Rating Minimal</label>
                <select id="filterMinRating" name="min_rating" class="al-select py-2">
                  <option value="0" @selected((float) request('min_rating', 0) == 0)>Semua Rating</option>
                  <option value="4" @selected((float) request('min_rating') == 4)>★ 4.0 ke atas</option>
                  <option value="4.5" @selected((float) request('min_rating') == 4.5)>★ 4.5 ke atas</option>
                  <option value="4.8" @selected((float) request('min_rating') == 4.8)>★ 4.8 ke atas</option>
                  <option value="4.9" @selected((float) request('min_rating') == 4.9)>★ 4.9 ke atas</option>
                </select>
              </div>

              <!-- Status Verifikasi -->
              <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" id="filterVerifiedOnly" name="verified" value="1" @checked(request()->boolean('verified'))>
                <label class="form-check-label small fw-semibold" for="filterVerifiedOnly" data-i18n="guides.filter_verified">Hanya Pemandu Terverifikasi</label>
              </div>

              <!-- Concierge Help Card (Sesuai Proposal hal. 24) -->
              <div class="p-3 rounded-4 bg-al-sage-soft border border-al mt-3">
                <h6 class="small fw-bold text-al-primary mb-1" data-i18n="guides.concierge_title">Butuh Pemandu Khusus?</h6>
                <p class="text-al-muted mb-2" style="font-size:12px;" data-i18n="guides.concierge_desc">Tim bantuan lokal kami dapat membantu merekomendasikan pemandu sesuai minat khusus perjalanan Anda.</p>
                <button type="button" class="btn btn-al-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#alSupportModal" data-i18n="guides.concierge_btn">Hubungi Pusat Bantuan</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Guide Grid + Pagination -->
      <div class="col-lg-9">
        @if($guides->count())
          <div id="alGuidesGrid" class="row g-4">
            @foreach($guides as $guide)
              <div class="col-md-6 col-xl-4">
                @include('guides._card', ['guide' => $guide])
              </div>
            @endforeach
          </div>
        @else
          <div id="alGuidesEmpty" class="al-empty-state mt-2">
            <div class="al-kpi-icon mx-auto mb-3"><i class="bi bi-search"></i></div>
            <h5 class="text-al-primary mb-2" data-i18n="guides.empty_title">Tidak ada pemandu yang cocok dengan filter Anda</h5>
            <p class="small text-al-muted mb-3" data-i18n="guides.empty_desc">Coba ubah kata kunci pencarian, perluas rentang tarif, atau reset filter untuk melihat semua pemandu lokal.</p>
            <a href="{{ route('guides.index') }}" class="btn btn-al-primary btn-sm" data-i18n="common.reset_filters">Reset Filter</a>
          </div>
        @endif

        @if($guides->hasPages())
          <nav aria-label="Pagination" class="d-flex justify-content-center mt-5" id="alGuidesPagination">
            {{ $guides->onEachSide(1)->links('pagination::bootstrap-5') }}
          </nav>
        @endif
      </div>
    </div>
  </div>
</section>
</form>
@endsection

@push('scripts')
<script src="{{ asset('js/search.js') }}"></script>
@endpush
