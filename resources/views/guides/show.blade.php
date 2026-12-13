@extends('layouts.app')

@section('title', 'Profil Pemandu — ARAHLOCAL')

@section('content')
<div id="alGuideProfileRoot"
     data-guide-id="{{ $guide->id }}"
     data-guide-slug="{{ $guide->slug }}"
     data-guide-name="{{ $guide->display_name }}"
     data-hourly-rate="{{ (int) $guide->hourly_rate }}">

    {{-- HERO SECTION --}}
    <section class="bg-al-cream-soft py-4 border-bottom border-al">
        <div class="container">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/') }}" data-i18n="nav.home">Beranda</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('guides.index') }}" data-i18n="nav.find_guide">Cari Pemandu</a>
                        </li>
                        <li class="breadcrumb-item active" id="gpBreadcrumbName">
                            {{ $guide->display_name }}
                        </li>
                    </ol>
                </nav>

                <div class="d-flex gap-2">
                    <button type="button" id="gpShareBtn" class="btn btn-al-cream btn-sm">
                        <i class="bi bi-share"></i>
                        <span data-i18n="profile_guide.share">Bagikan</span>
                    </button>

                    <button type="button" id="gpSaveBtn" class="btn btn-al-cream btn-sm">
                        <i class="bi bi-heart"></i>
                        <span id="gpSaveText" data-i18n="profile_guide.save">Simpan</span>
                    </button>
                </div>
            </div>

            {{-- Hero Photo --}}
            <div class="row g-3 mb-4">
                <div class="col-md-8">
                    <div class="rounded-4 overflow-hidden shadow-sm" style="height:320px;">
                        <img id="gpCoverImg"
                             src="https://upload.wikimedia.org/wikipedia/commons/thumb/8/8a/Rice_terraces%2C_Bali.jpg/960px-Rice_terraces%2C_Bali.jpg"
                             alt="Cover"
                             class="w-100 h-100"
                             style="object-fit:cover;">
                    </div>
                </div>

                <div class="col-md-4 d-none d-md-block">
                    <div class="rounded-4 overflow-hidden shadow-sm" style="height:320px;">
                        <img id="gpSecondCoverImg"
                             src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f7/Bali_-_bathing_%28Melukat%29_at_Pura_Tirta_Empul_%282025%29_-_img_07.jpg/960px-Bali_-_bathing_%28Melukat%29_at_Pura_Tirta_Empul_%282025%29_-_img_07.jpg"
                             alt="Activity"
                             class="w-100 h-100"
                             style="object-fit:cover;">
                    </div>
                </div>
            </div>

            {{-- Guide Identity --}}
            <div class="al-card p-4">
                <div class="row align-items-center g-3">

                    <div class="col-lg-8">
                        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">

                            <div class="position-relative flex-shrink-0">
                                <img id="gpAvatarImg"
                                     src="{{ $guide->photo_url }}"
                                     alt="{{ $guide->display_name }}"
                                     class="rounded-4 border border-2 border-white shadow-sm"
                                     style="width:92px;height:92px;object-fit:cover;">

                                <span id="gpVerifiedDot"
                                      class="position-absolute bottom-0 end-0 bg-al-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center border border-2 border-white {{ $guide->verification_status === 'verified' ? '' : 'd-none' }}"
                                      style="width:26px;height:26px;"
                                      title="Terverifikasi">
                                    <i class="bi bi-patch-check-fill small"></i>
                                </span>
                            </div>

                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">

                                    <h1 id="gpName" class="h3 mb-0 text-al-primary">
                                        {{ $guide->display_name }}
                                    </h1>

                                    <span id="gpLicenseBadge"
                                          class="al-badge al-badge-verified {{ $guide->verification_status === 'verified' ? '' : 'd-none' }}">
                                        Terverifikasi
                                    </span>

                                    <span id="gpHeadlineBadge" class="al-badge al-badge-cream">
                                        {{ $guide->headline }}
                                    </span>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-3 small text-al-muted mb-2">

                                    <span>
                                        <i class="bi bi-star-fill al-rating-star me-1"></i>
                                        <strong id="gpRating" class="text-dark">
                                            {{ number_format($guide->reviews_avg_rating ?? 0, 2) }}
                                        </strong>
                                        (
                                        <span id="gpReviewCount">{{ $guide->reviews_count ?? 0 }}</span>
                                        <span data-i18n="common.reviews">ulasan</span>
                                        )
                                    </span>

                                    <span>
                                        <i class="bi bi-geo-alt me-1 text-al-primary"></i>
                                        <span id="gpRegion">{{ $guide->region_label }}</span>
                                    </span>

                                    <span>
                                        <i class="bi bi-clock me-1 text-al-primary"></i>
                                        <span id="gpTimezone">WITA (UTC+8)</span>
                                    </span>

                                    <span>
                                        <i class="bi bi-lightning-charge me-1 text-al-accent"></i>
                                        <span data-i18n="profile_guide.response_time">Respons</span>:
                                        <strong id="gpResponse">&lt; 15 mnt</strong>
                                    </span>
                                </div>

                                <div id="gpLanguagePills" class="d-flex flex-wrap gap-1"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <button type="button"
                                id="gpChatTopBtn"
                                class="btn btn-al-outline px-4"
                                data-open-chat="1">
                            <i class="bi bi-chat-dots"></i>
                            <span data-i18n="common.chat_guide">Chat Pemandu</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <section class="py-4 py-lg-5">
        <div class="container">
            <div class="row g-4">

                {{-- LEFT COLUMN --}}
                <div class="col-lg-8 d-flex flex-column gap-4">

                    {{-- About --}}
                    <div class="al-card p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h2 class="h5 mb-0 text-al-primary">
                                <i class="bi bi-person-vcard me-2"></i>
                                <span data-i18n="profile_guide.about">Tentang Pemandu &amp; Filosofi</span>
                            </h2>

                            <span class="al-badge al-badge-cream">
                                <span data-i18n="profile_guide.experience">Pengalaman</span>:
                                <strong id="gpExpYears" class="ms-1">
                                    {{ $guide->experience_years }}
                                </strong>
                                &nbsp;
                                <span data-i18n="profile_guide.years">tahun</span>
                            </span>
                        </div>

                        <blockquote id="gpQuote"
                                    class="p-3 rounded-3 bg-al-cream border-start border-4 border-al-primary fst-italic text-al-primary mb-3"
                                    style="border-color:var(--al-primary)!important;">
                            {{ $guide->about_text }}
                        </blockquote>

                        <p id="gpOverview" class="text-al-muted mb-3">
                            {{ $guide->overview }}
                        </p>

                        <div id="gpSpecialtiesWrap" class="d-flex flex-wrap gap-2 mb-3"></div>

                        <div class="p-3 rounded-3 bg-al-sage-soft border border-al small text-al-primary d-flex align-items-start gap-2">
                            <i class="bi bi-shield-fill-check fs-5 mt-1"></i>
                            <div>
                                <strong>Komitmen Etika Pariwisata Lokal ARAHLOCAL:</strong>
                                Tanpa komisi toko suvenir tersembunyi. 100% pengalaman berfokus pada warisan budaya, keselamatan, dan dukungan langsung terhadap ekonomi warga setempat.
                            </div>
                        </div>
                    </div>

                    {{-- Gallery --}}
                    <div class="al-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h5 mb-0 text-al-primary">
                                <i class="bi bi-images me-2"></i>
                                <span data-i18n="profile_guide.gallery">Galeri Perjalanan</span>
                            </h2>
                            <span class="small text-al-muted">Klik foto untuk memperbesar</span>
                        </div>

                        <div id="gpGalleryGrid" class="row g-2 g-md-3"></div>
                    </div>

                    {{-- Certifications --}}
                    <div class="al-card p-4">
                        <h2 class="h5 text-al-primary mb-3">
                            <i class="bi bi-award me-2"></i>
                            <span data-i18n="profile_guide.licenses">Sertifikasi, Keamanan &amp; Kualifikasi</span>
                        </h2>

                        <div id="gpCertsGrid" class="row g-3"></div>
                    </div>

                    {{-- Inclusions and Exclusions --}}
                    <div class="al-card p-4">
                        <h2 class="h5 text-al-primary mb-3">
                            <i class="bi bi-list-check me-2"></i>
                            <span data-i18n="profile_guide.inclusions">Ketentuan Layanan &amp; Cakupan</span>
                        </h2>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <h6 class="small fw-bold text-al-primary mb-2">
                                    <i class="bi bi-check-circle-fill me-1"></i>
                                    <span data-i18n="profile_guide.included">Termasuk dalam Layanan</span>
                                </h6>

                                <ul id="gpInclusionsList"
                                    class="list-unstyled small text-al-muted d-flex flex-column gap-2 mb-0"></ul>
                            </div>

                            <div class="col-md-6">
                                <h6 class="small fw-bold text-danger mb-2">
                                    <i class="bi bi-x-circle-fill me-1"></i>
                                    <span data-i18n="profile_guide.not_included">Tidak Termasuk (Bayar di Lokasi)</span>
                                </h6>

                                <ul id="gpExclusionsList"
                                    class="list-unstyled small text-al-muted d-flex flex-column gap-2 mb-0"></ul>
                            </div>
                        </div>
                    </div>

                    {{-- Weekly Schedule --}}
                    <div class="al-card p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h2 class="h5 mb-0 text-al-primary">
                                <i class="bi bi-calendar-week me-2"></i>
                                <span data-i18n="profile_guide.schedule">Jadwal Ketersediaan Mingguan</span>
                            </h2>

                            <span class="small text-al-muted">
                                Pilih tanggal tersedia untuk langsung mengisi panel booking
                            </span>
                        </div>

                        <div id="gpWeeklyGrid"
                             class="row row-cols-2 row-cols-sm-4 row-cols-md-7 g-2"></div>
                    </div>

                    {{-- Reviews --}}
                    <div class="al-card p-4" id="reviews">
                        @if(session('success'))
                            <div class="alert alert-success small">{{ session('success') }}</div>
                        @endif
                        @if(session('error') || $errors->hasAny(['rating', 'review_text']))
                            <div class="alert alert-danger small">{{ session('error') ?? $errors->first() }}</div>
                        @endif

                        @if($reviewBooking)
                            <form method="POST" action="{{ route('reviews.store', $reviewBooking->id) }}"
                                  class="p-3 rounded-3 bg-al-cream-soft border border-al mb-3">
                                @csrf
                                <h3 class="h6 text-al-primary">Beri ulasan untuk booking {{ $reviewBooking->booking_code }}</h3>
                                <label class="al-label" for="reviewRating">Rating</label>
                                <select id="reviewRating" name="rating" class="al-select mb-2" required>
                                    @foreach([5, 4, 3, 2, 1] as $star)
                                        <option value="{{ $star }}" @selected((int) old('rating', 5) === $star)>{{ $star }} bintang</option>
                                    @endforeach
                                </select>
                                <label class="al-label" for="reviewText">Ulasan</label>
                                <textarea id="reviewText" name="review_text" class="al-input mb-2" rows="3"
                                          minlength="5" maxlength="2000" required>{{ old('review_text') }}</textarea>
                                <button type="submit" class="btn btn-al-primary btn-sm">Kirim Ulasan</button>
                            </form>
                        @endif

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h2 class="h5 mb-1 text-al-primary">
                                    <i class="bi bi-chat-square-quote me-2"></i>
                                    <span data-i18n="profile_guide.reviews">Rating &amp; Ulasan Wisatawan</span>
                                </h2>

                                <div class="small text-al-muted">
                                    Ulasan yang tersedia untuk pemandu ini
                                </div>
                            </div>

                            <div class="text-end">
                                <div class="h4 mb-0 text-al-primary">
                                    <i class="bi bi-star-fill al-rating-star me-1"></i>
                                    <span id="gpReviewScoreBig">
                                        {{ number_format($guide->reviews_avg_rating ?? 0, 2) }}
                                    </span>
                                </div>

                                <div class="small text-al-muted" id="gpReviewCountBig">
                                    {{ $guide->reviews_count ?? 0 }} ulasan
                                </div>
                            </div>
                        </div>

                        <div id="gpReviewsList" class="d-flex flex-column gap-3">
                            @forelse($guide->reviews as $review)
                                <div class="border rounded-3 p-3">
                                    <h6 class="mb-1 text-al-primary">
                                        {{ $review->reviewer_name }}
                                    </h6>

                                    <div class="small mb-2">
                                        <span class="text-warning">
                                            {{ str_repeat('★', min(5, max(0, (int) $review->rating))) }}
                                        </span>
                                    </div>

                                    @if($review->reviewer_location)
                                        <div class="small text-al-muted mb-2">
                                            {{ $review->reviewer_location }}
                                        </div>
                                    @endif

                                    <p class="small mb-0">
                                        {{ $review->review_text }}
                                    </p>

                                    @if(auth()->check() && (int) $review->user_id === (int) auth()->id())
                                        <form method="POST" action="{{ route('reviews.destroy', $review->id) }}" class="mt-2">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link btn-sm p-0 text-danger">Hapus ulasan saya</button>
                                        </form>
                                    @endif

                                    @if($review->guide_response)
                                        <div class="mt-3 p-3 rounded-3 bg-al-cream-soft small">
                                            <strong>Tanggapan Pemandu</strong>
                                            <p class="mb-0 mt-1">{{ $review->guide_response }}</p>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <p class="text-al-muted small mb-0">
                                    Belum ada ulasan untuk pemandu ini.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Similar Guides --}}
                    <div class="al-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="h5 mb-0 text-al-primary"
                                data-i18n="profile_guide.similar">
                                Pemandu Terverifikasi Serupa
                            </h2>

                            <a href="{{ route('guides.index') }}"
                               class="small fw-semibold"
                               data-i18n="home.dest_view_all">
                                Lihat Semua
                            </a>
                        </div>

                        <div id="gpSimilarGrid" class="row g-3">
                            @foreach($similarGuides as $similar)
                                <div class="col-md-4">
                                    <a href="{{ route('guides.show', $similar->id) }}"
                                       class="d-flex align-items-center gap-3 p-3 rounded-3 bg-al-cream-soft border border-al text-decoration-none text-dark h-100">
                                        @if($similar->photo_url)
                                            <img src="{{ $similar->photo_url }}"
                                                 alt="{{ $similar->display_name }}"
                                                 class="rounded-3 flex-shrink-0"
                                                 style="width:54px;height:54px;object-fit:cover;">
                                        @endif
                                        <div class="min-w-0">
                                            <div class="fw-bold small text-truncate">{{ $similar->display_name }}</div>
                                            <div class="text-al-muted text-truncate" style="font-size:11.5px;">{{ $similar->region_label }}</div>
                                            <div class="small fw-semibold text-al-primary">
                                                <i class="bi bi-star-fill al-rating-star me-1"></i>{{ number_format($similar->reviews_avg_rating ?? 0, 2) }}
                                                • Rp {{ number_format($similar->hourly_rate, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                {{-- RIGHT COLUMN: BOOKING PANEL --}}
                <div class="col-lg-4">
                    <div class="al-card p-4 al-sticky-panel"
                         style="position:sticky;top:92px;">

                        <div class="pb-3 mb-3 border-bottom border-al">
                            <div class="text-uppercase small fw-bold text-al-muted"
                                 style="letter-spacing:.06em;"
                                 data-i18n="profile_guide.book_panel_rate">
                                Tarif Standar Pemandu
                            </div>

                            <div class="d-flex align-items-baseline gap-1 mt-1">
                                <span id="bpRateIDR" class="h3 mb-0 text-al-primary">
                                    Rp {{ number_format($guide->hourly_rate, 0, ',', '.') }}
                                </span>

                                <span class="small text-al-muted" data-i18n="common.per_hour">/jam</span>
                            </div>

                            <div id="bpRateUSD" class="small text-al-muted">
                                Tarif dalam {{ $guide->currency }}
                            </div>
                        </div>

                        {{-- Date --}}
                        <div class="mb-3">
                            <label class="al-label"
                                   for="bpDateInput"
                                   data-i18n="profile_guide.select_date">
                                Tanggal Ekspedisi
                            </label>

                            <input type="date"
                                   id="bpDateInput"
                                   class="al-input"
                                   value="{{ now('Asia/Jakarta')->toDateString() }}"
                                   min="{{ now('Asia/Jakarta')->toDateString() }}">
                        </div>

                        {{-- Duration --}}
                        <div class="mb-3">
                            <label class="al-label"
                                   data-i18n="profile_guide.duration_slot">
                                Durasi &amp; Slot Waktu
                            </label>

                            <div class="row g-2">
                                <div class="col-6">
                                    <button type="button"
                                            class="btn btn-al-primary w-100 py-2 flex-column js-bp-duration"
                                            data-hours="4"
                                            data-slot="08:00 - 12:00">
                                        <span class="small fw-bold">Half Day (4j)</span>
                                        <span style="font-size:11px;opacity:.85;">08:00 - 12:00</span>
                                    </button>
                                </div>

                                <div class="col-6">
                                    <button type="button"
                                            class="btn btn-al-cream w-100 py-2 flex-column js-bp-duration"
                                            data-hours="8"
                                            data-slot="08:00 - 16:00">
                                        <span class="small fw-bold">Full Day (8j)</span>
                                        <span style="font-size:11px;opacity:.85;">08:00 - 16:00</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Guests --}}
                        <div class="mb-3">
                            <label class="al-label"
                                   data-i18n="profile_guide.party_size">
                                Jumlah Peserta
                            </label>

                            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-al-cream-soft border border-al">
                                <span class="small text-al-muted ps-2">
                                    Grup Privat (Maks. 6)
                                </span>

                                <div class="d-flex align-items-center gap-2">
                                    <button type="button"
                                            id="bpGuestMinus"
                                            class="btn btn-sm btn-al-cream px-2 py-0">−</button>

                                    <strong id="bpGuestCount" class="px-2">2</strong>

                                    <button type="button"
                                            id="bpGuestPlus"
                                            class="btn btn-sm btn-al-cream px-2 py-0">+</button>
                                </div>
                            </div>
                        </div>

                        {{-- Transport Add-on --}}
                        <div class="mb-3">
                            <label class="d-flex align-items-center justify-content-between gap-2 p-3 rounded-3 bg-al-cream-soft border border-al"
                                   style="cursor:pointer;">

                                <span class="small fw-medium"
                                      data-i18n="profile_guide.addon_transport">
                                    Tambah Mobil AC + BBM (+Rp 400.000/hari)
                                </span>

                                <input type="checkbox"
                                       id="bpAddonCheck"
                                       class="form-check-input m-0 flex-shrink-0">
                            </label>
                        </div>

                        {{-- Price Breakdown --}}
                        <div class="p-3 rounded-3 bg-al-cream mb-3 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-al-muted">
                                    <span data-i18n="profile_guide.guide_fee">Honorarium Pemandu</span>
                                    (<span id="bpHoursText">4</span>j)
                                </span>

                                <strong id="bpGuideFee">Rp 1.000.000</strong>
                            </div>

                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-al-muted"
                                      data-i18n="profile_guide.platform_fee">
                                    Biaya Layanan Platform (5%)
                                </span>

                                <strong id="bpPlatformFee">Rp 50.000</strong>
                            </div>

                            <div id="bpAddonRow"
                                 class="d-flex justify-content-between mb-1 d-none">
                                <span class="text-al-muted"
                                      data-i18n="profile_guide.addon_fee">
                                    Tambahan Transportasi
                                </span>

                                <strong>Rp 400.000</strong>
                            </div>

                            <div class="d-flex justify-content-between align-items-baseline pt-2 mt-2 border-top border-al">
                                <strong class="text-al-primary"
                                        data-i18n="profile_guide.total_estimate">
                                    Total Estimasi Biaya
                                </strong>

                                <div class="text-end">
                                    <div id="bpTotalIDR"
                                         class="h5 mb-0 text-al-primary">
                                        Rp 1.050.000
                                    </div>

                                    <div id="bpTotalUSD"
                                         class="text-al-muted"
                                         style="font-size:11px;">
                                        Estimasi
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="d-grid gap-2">
                            <a href="{{ route('booking.checkout', ['id' => $guide->id]) }}"
                               id="bpProceedBookingBtn"
                               class="btn btn-al-primary py-2">
                                <span data-i18n="common.book_now">Pesan Pemandu</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>

                            <button type="button"
                                    id="bpChatBtn"
                                    class="btn btn-al-outline py-2"
                                    data-open-chat="1">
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

{{-- Lightbox Gallery Modal --}}
<div class="modal fade" id="gpLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="text-end mb-2">
                <button type="button"
                        class="btn btn-light btn-sm rounded-pill px-3"
                        data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i> Tutup
                </button>
            </div>

            <img id="gpLightboxImg"
                 src=""
                 alt="Gallery preview"
                 class="w-100 rounded-4 shadow-lg"
                 style="max-height:80vh;object-fit:contain;background:#000;">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/guide-profile.js') }}"></script>
@endpush
