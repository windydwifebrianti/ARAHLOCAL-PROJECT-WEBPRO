@extends('layouts.app')

@section('title', 'Profil Pemandu — ARAHLOCAL')

@section('content')
<div id="alGuideProfileRoot" data-guide-id="{{ $guideId ?? '1' }}">
  <section class="bg-al-cream-soft py-4 border-bottom border-al">
    <div class="container">
      <!-- Breadcrumb + Share & Save -->
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}" data-i18n="nav.home">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ url('/guides') }}" data-i18n="nav.find_guide">Cari Pemandu</a></li>
            <li class="breadcrumb-item active" id="gpBreadcrumbName">I Wayan Sudarma</li>
          </ol>
        </nav>
        <div class="d-flex gap-2">
          <button type="button" id="gpShareBtn" class="btn btn-al-cream btn-sm"><i class="bi bi-share"></i> <span data-i18n="profile_guide.share">Bagikan</span></button>
          <button type="button" id="gpSaveBtn" class="btn btn-al-cream btn-sm"><i class="bi bi-heart"></i> <span id="gpSaveText" data-i18n="profile_guide.save">Simpan</span></button>
        </div>
      </div>

      <!-- Hero Photo Mosaic (Sesuai Proposal hal. 25) -->
      <div class="row g-3 mb-4">
        <div class="col-md-8">
          <div class="rounded-4 overflow-hidden shadow-sm" style="height:320px;">
            <img id="gpCoverImg" src="{{ asset('images/destinations/ubud.jpg') }}" alt="Cover" class="w-100 h-100" style="object-fit:cover;">
          </div>
        </div>
        <div class="col-md-4 d-none d-md-block">
          <div class="rounded-4 overflow-hidden shadow-sm" style="height:320px;">
            <img id="gpSecondCoverImg" src="{{ asset('images/activities/melukat-ritual.jpg') }}" alt="Activity" class="w-100 h-100" style="object-fit:cover;">
          </div>
        </div>
      </div>

      <!-- Overlapping Guide Identity Card -->
      <div class="al-card p-4">
        <div class="row align-items-center g-3">
          <div class="col-lg-8">
            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
              <div class="position-relative flex-shrink-0">
                <img id="gpAvatarImg" src="{{ asset('images/guides/guide-wayan.jpg') }}" alt="Guide" class="rounded-4 border border-2 border-white shadow-sm" style="width:92px;height:92px;object-fit:cover;">
                <span id="gpVerifiedDot" class="position-absolute bottom-0 end-0 bg-al-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center border border-2 border-white" style="width:26px;height:26px;" title="Terverifikasi">
                  <i class="bi bi-patch-check-fill small"></i>
                </span>
              </div>
              <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                  <h1 id="gpName" class="h3 mb-0 text-al-primary">I Wayan Sudarma</h1>
                  <span id="gpLicenseBadge" class="al-badge al-badge-verified">HPI-BLI-8941</span>
                  <span id="gpHeadlineBadge" class="al-badge al-badge-cream">Naturalis Ubud</span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3 small text-al-muted mb-2">
                  <span><i class="bi bi-star-fill al-rating-star me-1"></i><strong id="gpRating" class="text-dark">4.98</strong> (<span id="gpReviewCount">142</span> <span data-i18n="common.reviews">ulasan</span>)</span>
                  <span><i class="bi bi-geo-alt me-1 text-al-primary"></i><span id="gpRegion">Ubud &amp; Gianyar, Bali</span></span>
                  <span><i class="bi bi-clock me-1 text-al-primary"></i><span id="gpTimezone">WITA (UTC+8)</span></span>
                  <span><i class="bi bi-lightning-charge me-1 text-al-accent"></i><span data-i18n="profile_guide.response_time">Respons</span>: <strong id="gpResponse">&lt; 15 mnt</strong></span>
                </div>
                <div id="gpLanguagePills" class="d-flex flex-wrap gap-1"></div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 text-lg-end">
            <button type="button" id="gpChatTopBtn" class="btn btn-al-outline px-4" data-open-chat="1">
              <i class="bi bi-chat-dots"></i>
              <span data-i18n="common.chat_guide">Chat Pemandu</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Main 2-Column Content (Left: Details | Right: Sticky Booking Panel) -->
  <section class="py-4 py-lg-5">
    <div class="container">
      <div class="row g-4">
        <!-- LEFT COLUMN -->
        <div class="col-lg-8 d-flex flex-column gap-4">
          <!-- About & Philosophy -->
          <div class="al-card p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <h2 class="h5 mb-0 text-al-primary"><i class="bi bi-person-vcard me-2"></i><span data-i18n="profile_guide.about">Tentang Pemandu &amp; Filosofi</span></h2>
              <span class="al-badge al-badge-cream"><span data-i18n="profile_guide.experience">Pengalaman</span>: <strong id="gpExpYears" class="ms-1">8</strong>&nbsp;<span data-i18n="profile_guide.years">tahun</span></span>
            </div>
            <blockquote id="gpQuote" class="p-3 rounded-3 bg-al-cream border-start border-4 border-al-primary fst-italic text-al-primary mb-3" style="border-color:var(--al-primary)!important;"></blockquote>
            <p id="gpOverview" class="text-al-muted mb-3"></p>
            <div id="gpSpecialtiesWrap" class="d-flex flex-wrap gap-2 mb-3"></div>
            <div class="p-3 rounded-3 bg-al-sage-soft border border-al small text-al-primary d-flex align-items-start gap-2">
              <i class="bi bi-shield-fill-check fs-5 mt-1"></i>
              <div>
                <strong>Komitmen Etika Pariwisata Lokal ARAHLOCAL:</strong> Tanpa komisi toko suvenir tersembunyi. 100% pengalaman berfokus pada warisan budaya, keselamatan, dan dukungan langsung terhadap ekonomi warga setempat.
              </div>
            </div>
          </div>

          <!-- Visual Field Journal Gallery -->
          <div class="al-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h2 class="h5 mb-0 text-al-primary"><i class="bi bi-images me-2"></i><span data-i18n="profile_guide.gallery">Galeri Perjalanan</span></h2>
              <span class="small text-al-muted">Klik foto untuk memperbesar</span>
            </div>
            <div id="gpGalleryGrid" class="row g-2 g-md-3"></div>
          </div>

          <!-- Licenses & Qualifications -->
          <div class="al-card p-4">
            <h2 class="h5 text-al-primary mb-3"><i class="bi bi-award me-2"></i><span data-i18n="profile_guide.licenses">Sertifikasi, Keamanan &amp; Kualifikasi</span></h2>
            <div id="gpCertsGrid" class="row g-3"></div>
          </div>

          <!-- Transparent Inclusions & Boundaries -->
          <div class="al-card p-4">
            <h2 class="h5 text-al-primary mb-3"><i class="bi bi-list-check me-2"></i><span data-i18n="profile_guide.inclusions">Ketentuan Layanan &amp; Cakupan</span></h2>
            <div class="row g-4">
              <div class="col-md-6">
                <h6 class="small fw-bold text-al-primary mb-2"><i class="bi bi-check-circle-fill me-1"></i><span data-i18n="profile_guide.included">Termasuk dalam Layanan</span></h6>
                <ul id="gpInclusionsList" class="list-unstyled small text-al-muted d-flex flex-column gap-2 mb-0"></ul>
              </div>
              <div class="col-md-6">
                <h6 class="small fw-bold text-danger mb-2"><i class="bi bi-x-circle-fill me-1"></i><span data-i18n="profile_guide.not_included">Tidak Termasuk (Bayar di Lokasi)</span></h6>
                <ul id="gpExclusionsList" class="list-unstyled small text-al-muted d-flex flex-column gap-2 mb-0"></ul>
              </div>
            </div>
          </div>

          <!-- Weekly Schedule & Slots (Sesuai Proposal hal. 26) -->
          <div class="al-card p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <h2 class="h5 mb-0 text-al-primary"><i class="bi bi-calendar-week me-2"></i><span data-i18n="profile_guide.schedule">Jadwal Ketersediaan Mingguan</span></h2>
              <span class="small text-al-muted">Pilih tanggal tersedia untuk langsung mengisi panel booking</span>
            </div>
            <div id="gpWeeklyGrid" class="row row-cols-2 row-cols-sm-4 row-cols-md-7 g-2"></div>
          </div>

          <!-- Traveler Reviews & Stories -->
          <div class="al-card p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <div>
                <h2 class="h5 mb-1 text-al-primary"><i class="bi bi-chat-square-quote me-2"></i><span data-i18n="profile_guide.reviews">Rating &amp; Ulasan Wisatawan</span></h2>
                <div class="small text-al-muted">100% ulasan dari ekspedisi terverifikasi</div>
              </div>
              <div class="text-end">
                <div class="h4 mb-0 text-al-primary"><i class="bi bi-star-fill al-rating-star me-1"></i><span id="gpReviewScoreBig">4.98</span></div>
                <div class="small text-al-muted" id="gpReviewCountBig">142 ulasan</div>
              </div>
            </div>
            <div id="gpReviewsList" class="d-flex flex-column gap-3"></div>
          </div>

          <!-- Similar Certified Guides -->
          <div class="al-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h2 class="h5 mb-0 text-al-primary" data-i18n="profile_guide.similar">Pemandu Terverifikasi Serupa</h2>
              <a href="{{ url('/guides') }}" class="small fw-semibold" data-i18n="home.dest_view_all">Lihat Semua</a>
            </div>
            <div id="gpSimilarGrid" class="row g-3"></div>
          </div>
        </div>

        <!-- RIGHT COLUMN: STICKY BOOKING PANEL (Sesuai Proposal hal. 25) -->
        <div class="col-lg-4">
          <div class="al-card p-4 al-sticky-panel" style="position:sticky;top:92px;">
            <div class="pb-3 mb-3 border-bottom border-al">
              <div class="text-uppercase small fw-bold text-al-muted" style="letter-spacing:.06em;" data-i18n="profile_guide.book_panel_rate">Tarif Standar Pemandu</div>
              <div class="d-flex align-items-baseline gap-1 mt-1">
                <span id="bpRateIDR" class="h3 mb-0 text-al-primary">Rp 250.000</span>
                <span class="small text-al-muted" data-i18n="common.per_hour">/jam</span>
              </div>
              <div id="bpRateUSD" class="small text-al-muted">approx. ~$16 USD / hr</div>
            </div>

            <!-- Date -->
            <div class="mb-3">
              <label class="al-label" for="bpDateInput" data-i18n="profile_guide.select_date">Tanggal Ekspedisi</label>
              <input type="date" id="bpDateInput" class="al-input" value="{{ now('Asia/Jakarta')->toDateString() }}" min="{{ now('Asia/Jakarta')->toDateString() }}">
            </div>

            <!-- Duration & Time Slot -->
            <div class="mb-3">
              <label class="al-label" data-i18n="profile_guide.duration_slot">Durasi &amp; Slot Waktu</label>
              <div class="row g-2">
                <div class="col-6">
                  <button type="button" class="btn btn-al-primary w-100 py-2 flex-column js-bp-duration" data-hours="4" data-slot="08:00 - 12:00">
                    <span class="small fw-bold">Half Day (4j)</span>
                    <span style="font-size:11px;opacity:.85;">08:00 - 12:00</span>
                  </button>
                </div>
                <div class="col-6">
                  <button type="button" class="btn btn-al-cream w-100 py-2 flex-column js-bp-duration" data-hours="8" data-slot="08:00 - 16:00">
                    <span class="small fw-bold">Full Day (8j)</span>
                    <span style="font-size:11px;opacity:.85;">08:00 - 16:00</span>
                  </button>
                </div>
              </div>
            </div>

            <!-- Party Size Stepper -->
            <div class="mb-3">
              <label class="al-label" data-i18n="profile_guide.party_size">Jumlah Peserta</label>
              <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-al-cream-soft border border-al">
                <span class="small text-al-muted ps-2">Grup Privat (Maks. 6)</span>
                <div class="d-flex align-items-center gap-2">
                  <button type="button" id="bpGuestMinus" class="btn btn-sm btn-al-cream px-2 py-0">−</button>
                  <strong id="bpGuestCount" class="px-2">2</strong>
                  <button type="button" id="bpGuestPlus" class="btn btn-sm btn-al-cream px-2 py-0">+</button>
                </div>
              </div>
            </div>

            <!-- Optional Add-on -->
            <div class="mb-3">
              <label class="d-flex align-items-center justify-content-between gap-2 p-3 rounded-3 bg-al-cream-soft border border-al" style="cursor:pointer;">
                <span class="small fw-medium" data-i18n="profile_guide.addon_transport">Tambah Mobil AC + BBM (+Rp 400.000/hari)</span>
                <input type="checkbox" id="bpAddonCheck" class="form-check-input m-0 flex-shrink-0">
              </label>
            </div>

            <!-- Live Price Breakdown -->
            <div class="p-3 rounded-3 bg-al-cream mb-3 small">
              <div class="d-flex justify-content-between mb-1">
                <span class="text-al-muted"><span data-i18n="profile_guide.guide_fee">Honorarium Pemandu</span> (<span id="bpHoursText">4</span>j)</span>
                <strong id="bpGuideFee">Rp 1.000.000</strong>
              </div>
              <div class="d-flex justify-content-between mb-1">
                <span class="text-al-muted" data-i18n="profile_guide.platform_fee">Biaya Layanan Platform (5%)</span>
                <strong id="bpPlatformFee">Rp 50.000</strong>
              </div>
              <div id="bpAddonRow" class="d-flex justify-content-between mb-1 d-none">
                <span class="text-al-muted" data-i18n="profile_guide.addon_fee">Tambahan Transportasi</span>
                <strong>Rp 400.000</strong>
              </div>
              <div class="d-flex justify-content-between align-items-baseline pt-2 mt-2 border-top border-al">
                <strong class="text-al-primary" data-i18n="profile_guide.total_estimate">Total Estimasi Biaya</strong>
                <div class="text-end">
                  <div id="bpTotalIDR" class="h5 mb-0 text-al-primary">Rp 1.050.000</div>
                  <div id="bpTotalUSD" class="text-al-muted" style="font-size:11px;">~$66 USD</div>
                </div>
              </div>
            </div>

            <div class="d-grid gap-2">
              <a href="#" id="bpProceedBookingBtn" class="btn btn-al-primary py-2">
                <span data-i18n="common.book_now">Pesan Pemandu</span>
                <i class="bi bi-arrow-right"></i>
              </a>
              <button type="button" id="bpChatBtn" class="btn btn-al-outline py-2" data-open-chat="1">
                <i class="bi bi-chat-dots"></i>
                <span data-i18n="common.chat_guide">Chat Pemandu</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Lightbox Gallery Modal -->
<div class="modal fade" id="gpLightboxModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content bg-transparent border-0">
      <div class="text-end mb-2">
        <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Tutup</button>
      </div>
      <img id="gpLightboxImg" src="" alt="Gallery preview" class="w-100 rounded-4 shadow-lg" style="max-height:80vh;object-fit:contain;background:#000;">
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/guide-profile.js') }}"></script>
@endpush
