@extends('layouts.app')

@section('title', 'Detail Booking ' . $booking['code'] . ' — ARAHLOCAL')

@section('content')
@php $p = $booking['pricing']; @endphp

<section class="bg-al-cream border-bottom border-al py-4">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-2">
      <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('bookings.index') }}">Riwayat Booking</a></li>
        <li class="breadcrumb-item active">{{ $booking['code'] }}</li>
      </ol>
    </nav>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <h1 class="h3 text-al-primary mb-0"><i class="bi bi-receipt me-2"></i>{{ $booking['code'] }}</h1>
      <span class="al-badge {{ $booking['status_class'] }} px-3 py-2"><i class="bi {{ $booking['status_icon'] }}"></i>{{ $booking['status_label'] }}</span>
    </div>
  </div>
</section>

<section class="py-4 py-lg-5">
  <div class="container">
    <div class="row g-4">

      <div class="col-lg-8 d-flex flex-column gap-4">

        <!-- Pemandu & jadwal -->
        <div class="al-card p-4">
          <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom border-al">
            <img src="{{ $booking['guide']['photo'] }}" onerror="this.onerror=null;this.src='{{ \App\Support\BookingLabels::fallbackPhoto() }}'" alt="{{ $booking['guide']['name'] }}" class="rounded-3" style="width:72px;height:72px;object-fit:cover;">
            <div>
              <h2 class="h5 mb-1 text-al-primary"><a href="{{ $booking['guide']['url'] }}" class="text-decoration-none">{{ $booking['guide']['name'] }}</a></h2>
              <div class="small text-al-muted"><i class="bi bi-geo-alt me-1"></i>{{ $booking['guide']['region'] }}</div>
            </div>
          </div>

          <div class="small d-flex flex-column gap-2">
            <div class="d-flex justify-content-between"><span class="text-al-muted">Tanggal</span><strong>{{ $booking['date_label'] }}</strong></div>
            <div class="d-flex justify-content-between"><span class="text-al-muted">Jam</span><strong>{{ $booking['start_time'] }}–{{ $booking['end_time'] }} {{ $booking['timezone'] }}</strong></div>
            <div class="d-flex justify-content-between"><span class="text-al-muted">Durasi</span><strong>{{ $booking['duration_hours'] }} jam</strong></div>
            <div class="d-flex justify-content-between"><span class="text-al-muted">Peserta</span><strong>{{ $booking['guests'] }} orang</strong></div>
            <div class="d-flex justify-content-between"><span class="text-al-muted">Titik temu</span><strong class="text-end">{{ $booking['meeting_point'] ?: '-' }}</strong></div>
            @if ($booking['notes'])
              <div class="d-flex justify-content-between"><span class="text-al-muted">Catatan</span><strong class="text-end" style="max-width:60%;">{{ $booking['notes'] }}</strong></div>
            @endif
            @if ($booking['cancel_reason'])
              <div class="d-flex justify-content-between"><span class="text-al-muted">Alasan dibatalkan</span><strong class="text-end" style="max-width:60%;">{{ $booking['cancel_reason'] }}</strong></div>
            @endif
          </div>
        </div>

        <!-- Rincian biaya -->
        <div class="al-card p-4">
          <h2 class="h6 text-al-primary mb-3">Rincian Biaya</h2>
          <div class="p-3 rounded-3 bg-al-cream small">
            <div class="d-flex justify-content-between mb-1"><span>Honorarium Pemandu ({{ $p['hours'] }} jam × Rp {{ number_format($p['hourly_rate'], 0, ',', '.') }})</span><span>Rp {{ number_format($p['guide_fee'], 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between mb-1"><span>Biaya Layanan Platform</span><span>Rp {{ number_format($p['service_fee'], 0, ',', '.') }}</span></div>
            @if ($p['transport_fee'] > 0)
              <div class="d-flex justify-content-between mb-1"><span>Transportasi (mobil AC + BBM)</span><span>Rp {{ number_format($p['transport_fee'], 0, ',', '.') }}</span></div>
            @endif
            <div class="d-flex justify-content-between fw-bold text-al-primary pt-2 mt-2 border-top border-al"><span>Total</span><span>{{ $booking['total_formatted'] }}</span></div>
          </div>
          <div class="small text-al-muted mt-2">Status pembayaran: <strong>{{ $booking['payment_label'] }}</strong></div>
        </div>

        <!-- Riwayat pembayaran -->
        <div class="al-card p-4">
          <h2 class="h6 text-al-primary mb-3">Riwayat Pembayaran</h2>
          @forelse ($booking['payments'] as $pay)
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small py-2 border-bottom border-al">
              <div>
                <strong>{{ $pay['code'] }}</strong> • {{ $pay['method'] }}
                <div class="text-al-muted">Dibuat {{ $pay['created'] }}@if ($pay['paid']) • Dibayar {{ $pay['paid'] }}@endif</div>
              </div>
              <div class="text-end"><div class="fw-semibold">{{ $pay['amount'] }}</div><div class="text-al-muted">{{ $pay['status_label'] }}</div></div>
            </div>
          @empty
            <div class="small text-al-muted">Belum ada percobaan pembayaran.</div>
          @endforelse
        </div>

        <!-- Refund -->
        @if (count($booking['refunds']))
          <div class="al-card p-4">
            <h2 class="h6 text-al-primary mb-3">Refund</h2>
            @foreach ($booking['refunds'] as $refund)
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small py-2 border-bottom border-al">
                <div>
                  <strong>{{ $refund['code'] }}</strong> • {{ $refund['percentage'] }}% dari total
                  @if ($refund['processed'])<div class="text-al-muted">Diproses {{ $refund['processed'] }}</div>@endif
                </div>
                <div class="text-end"><div class="fw-semibold">{{ $refund['amount'] }}</div><div class="text-al-muted">{{ $refund['status_label'] }}</div></div>
              </div>
            @endforeach
          </div>
        @endif
      </div>

      <!-- Aksi -->
      <div class="col-lg-4">
        <div class="al-card p-4 d-flex flex-column gap-2" style="position:sticky;top:92px;">
          <h2 class="h6 text-al-primary mb-2">Tindakan</h2>

          @if ($booking['can_pay'])
            <a href="{{ $booking['urls']['pay'] }}" class="btn btn-al-primary"><i class="bi bi-wallet2"></i> Bayar Sekarang</a>
            @if ($booking['seconds_left'] !== null)
              <div class="small text-warning-emphasis"><i class="bi bi-hourglass-split me-1"></i>Bayar sebelum <span class="js-countdown" data-seconds="{{ $booking['seconds_left'] }}">--:--</span></div>
            @endif
          @endif

          @if ($booking['can_cancel'])
            <button type="button" class="btn btn-outline-danger js-bk-cancel" data-code="{{ $booking['code'] }}"><i class="bi bi-x-circle"></i> Batalkan Booking</button>
          @endif

          @if ($booking['can_review'])
            <a href="{{ $booking['review_url'] }}" class="btn btn-al-primary"><i class="bi bi-star-fill"></i> Beri Ulasan</a>
          @endif

          @if (in_array($booking['status'], ['completed', 'cancelled', 'expired'], true))
            <a href="{{ $booking['urls']['rebook'] }}" class="btn btn-al-secondary">Pesan Lagi</a>
          @endif

          <a href="{{ route('bookings.index') }}" class="btn btn-al-cream"><i class="bi bi-arrow-left"></i> Kembali ke Riwayat</a>
        </div>
      </div>
    </div>
  </div>
</section>

@include('bookings._cancel_modal')
@endsection

@push('scripts')
<script src="{{ asset('js/booking-utils.js') }}"></script>
<script src="{{ asset('js/bookings.js') }}"></script>
@endpush
