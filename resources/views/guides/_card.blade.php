{{-- Kartu guide di katalog. Variabel: $guide (GuideProfile + reviews_count + reviews_avg_rating) --}}
<article class="al-guide-card">
  <div class="al-guide-card-media">
    <a href="{{ route('guides.show', $guide->id) }}">
      @if($guide->photo_url)
        <img src="{{ $guide->photo_url }}" alt="{{ $guide->display_name }}" loading="lazy">
      @else
        <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-al-cream text-al-muted" style="min-height:200px;">
          <i class="bi bi-person fs-1"></i>
        </div>
      @endif
    </a>

    <span class="al-guide-license-badge">
      @if($guide->verification_status === 'verified')
        <i class="bi bi-patch-check-fill text-al-primary"></i> Terverifikasi
      @else
        <i class="bi bi-clock"></i> Menunggu verifikasi
      @endif
    </span>

    <button type="button" class="al-fav-btn" data-fav-guide="{{ $guide->id }}" aria-label="Simpan favorit">
      <i class="bi bi-heart"></i>
    </button>
  </div>

  <div class="al-guide-card-body">
    <div class="d-flex justify-content-between align-items-center mb-1">
      <span class="text-uppercase fw-bold text-al-secondary" style="font-size:11px;letter-spacing:.04em;">{{ $guide->region_label }}</span>
      <span class="small fw-bold">
        <i class="bi bi-star-fill al-rating-star me-1"></i>
        @if($guide->reviews_count)
          {{ number_format($guide->reviews_avg_rating, 2) }}
          <span class="text-al-muted fw-normal">({{ $guide->reviews_count }})</span>
        @else
          <span class="text-al-muted fw-normal">Belum ada ulasan</span>
        @endif
      </span>
    </div>

    <h5 class="mb-1 fs-6">
      <a href="{{ route('guides.show', $guide->id) }}" class="text-decoration-none text-dark">{{ $guide->display_name }}</a>
    </h5>

    <p class="small text-al-muted mb-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
      {{ $guide->short_bio }}
    </p>

    <div class="d-flex flex-wrap gap-1 mb-2">
      <span class="al-guide-tag"><i class="bi bi-compass"></i>{{ $guide->headline }}</span>
    </div>

    <div class="mt-auto pt-3 border-top border-al d-flex justify-content-between align-items-center gap-2">
      <div>
        <div class="text-al-muted" style="font-size:11px;" data-i18n="common.hourly_rate">Tarif per Jam</div>
        <div class="fw-bold text-al-primary">
          Rp {{ number_format($guide->hourly_rate, 0, ',', '.') }}<span class="fw-normal small text-al-muted" data-i18n="common.per_hour">/jam</span>
        </div>
      </div>
      <a href="{{ route('guides.show', $guide->id) }}" class="btn btn-al-primary btn-sm px-3" data-i18n="common.view_profile">Lihat Profil</a>
    </div>
  </div>
</article>
