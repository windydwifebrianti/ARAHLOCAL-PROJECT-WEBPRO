@extends('layouts.app')

@section('title', 'Riwayat Pemesanan — ARAHLOCAL')

@section('content')
<section class="bg-al-cream border-bottom border-al py-4">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-2">
      <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}" data-i18n="nav.home">Beranda</a></li>
        <li class="breadcrumb-item active" data-i18n="nav.bookings">Riwayat Booking</li>
      </ol>
    </nav>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
      <div>
        <h1 class="h2 text-al-primary mb-1" data-i18n="bookings.title">Riwayat Pemesanan Saya</h1>
        <p class="text-al-muted mb-0">Pantau status reservasi, selesaikan pembayaran, batalkan booking, atau beri ulasan untuk perjalanan yang telah selesai.</p>
      </div>
      <a href="{{ url('/guides') }}" class="btn btn-al-primary btn-sm">
        <i class="bi bi-plus-lg"></i> <span data-i18n="nav.find_guide">Cari Pemandu Baru</span>
      </a>
    </div>
  </div>
</section>

<section class="py-4 py-lg-5">
  <div class="container">

    <!-- Filter status -->
    <div class="al-tabs mb-4" role="tablist">
      @foreach ($tabs as $key => $label)
        <a href="{{ route('bookings.index', $key === 'all' ? [] : ['status' => $key]) }}"
           class="al-tab-btn text-decoration-none {{ $filter === $key ? 'active' : '' }}">{{ $label }}</a>
      @endforeach
    </div>

    <div id="alBookingsContainer" class="d-flex flex-column gap-3">
      @forelse ($bookings as $b)
        <div class="al-card p-4" data-booking-code="{{ $b['code'] }}">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom border-al">
            <div class="d-flex flex-wrap align-items-center gap-2">
              <span class="al-badge {{ $b['status_class'] }}"><i class="bi {{ $b['status_icon'] }}"></i>{{ $b['status_label'] }}</span>
              <span class="al-badge al-badge-cream">{{ $b['code'] }}</span>
              <span class="small text-al-muted"><i class="bi bi-credit-card me-1"></i>{{ $b['payment_label'] }}</span>
            </div>
            <div class="fw-bold text-al-primary fs-5">{{ $b['total_formatted'] }}</div>
          </div>

          <div class="row align-items-center g-3">
            <div class="col-lg-7 d-flex align-items-center gap-3">
              <img src="{{ $b['guide']['photo'] }}" onerror="this.onerror=null;this.src='{{ \App\Support\BookingLabels::fallbackPhoto() }}'" alt="{{ $b['guide']['name'] }}" class="rounded-3 flex-shrink-0" style="width:72px;height:72px;object-fit:cover;">
              <div>
                <h5 class="fs-6 mb-1 text-al-primary"><a href="{{ $b['guide']['url'] }}" class="text-decoration-none">{{ $b['guide']['name'] }}</a></h5>
                <div class="small text-al-muted"><i class="bi bi-geo-alt me-1 text-al-secondary"></i>{{ $b['guide']['region'] }}</div>
                <div class="small text-al-muted mt-1">
                  <i class="bi bi-calendar-event me-1"></i>{{ $b['date_label'] }} • {{ $b['start_time'] }}–{{ $b['end_time'] }} {{ $b['timezone_short'] }}
                  • {{ $b['duration_hours'] }} jam • {{ $b['guests'] }} peserta
                </div>
                @if ($b['status'] === 'pending' && $b['seconds_left'] !== null)
                  <div class="small text-warning-emphasis mt-1">
                    <i class="bi bi-hourglass-split me-1"></i>Bayar sebelum <span class="js-countdown" data-seconds="{{ $b['seconds_left'] }}">--:--</span>
                  </div>
                @endif
              </div>
            </div>

            <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end gap-2">
              <a href="{{ $b['urls']['show'] }}" class="btn btn-al-cream btn-sm"><i class="bi bi-receipt"></i> Detail</a>

              @if ($b['can_pay'])
                <a href="{{ $b['urls']['pay'] }}" class="btn btn-al-primary btn-sm"><i class="bi bi-wallet2"></i> Bayar Sekarang</a>
              @endif

              @if ($b['can_cancel'])
                <button type="button" class="btn btn-outline-danger btn-sm js-bk-cancel" data-code="{{ $b['code'] }}"><i class="bi bi-x-circle"></i> Batalkan</button>
              @endif

              @if ($b['can_review'])
                <a href="{{ $b['review_url'] }}" class="btn btn-al-primary btn-sm"><i class="bi bi-star-fill"></i> Beri Ulasan</a>
              @endif

              @if (in_array($b['status'], ['completed', 'cancelled', 'expired'], true))
                <a href="{{ $b['urls']['rebook'] }}" class="btn btn-al-secondary btn-sm">Pesan Lagi</a>
              @endif
            </div>
          </div>
        </div>
      @empty
        <div class="al-empty-state">
          <div class="al-kpi-icon mx-auto mb-3"><i class="bi bi-calendar-x"></i></div>
          <h5 class="text-al-primary mb-2">Belum ada riwayat booking pada kategori ini</h5>
          <p class="small text-al-muted mb-3">Mulai eksplorasi pemandu lokal terverifikasi untuk merencanakan perjalanan Anda.</p>
          <a href="{{ url('/guides') }}" class="btn btn-al-primary btn-sm">Cari Pemandu</a>
        </div>
      @endforelse
    </div>

    @if ($bookings->hasPages())
      <div class="mt-4 d-flex justify-content-center">
        {{ $bookings->links('pagination::bootstrap-5') }}
      </div>
    @endif
  </div>
</section>

@include('bookings._cancel_modal')
@endsection

@push('scripts')
<script src="{{ asset('js/booking-utils.js') }}"></script>
<script src="{{ asset('js/bookings.js') }}"></script>
@endpush
