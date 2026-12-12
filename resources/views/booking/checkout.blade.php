@extends('layouts.app')

@section('title', 'Pemesanan & Pembayaran — ARAHLOCAL')

@section('content')
@php
    $serviceFeePercent = rtrim(rtrim(number_format((float) config('booking.service_fee_percent', 5), 2, ',', '.'), '0'), ',');
@endphp

<div id="alCheckoutRoot" data-guide-id="{{ $guide->id }}">
  <section class="bg-al-cream border-bottom border-al py-4">
    <div class="container">
      <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb small mb-0">
          <li class="breadcrumb-item"><a href="{{ url('/') }}" data-i18n="nav.home">Beranda</a></li>
          <li class="breadcrumb-item"><a href="{{ url('/guides') }}" data-i18n="nav.find_guide">Cari Pemandu</a></li>
          <li class="breadcrumb-item active" data-i18n="checkout.title">Pemesanan &amp; Pembayaran</li>
        </ol>
      </nav>
      <h1 class="h2 text-al-primary mb-3" data-i18n="checkout.title">Pemesanan &amp; Pembayaran</h1>

      <!-- Indikator 3 langkah -->
      <div class="d-flex flex-wrap gap-2">
        <span class="al-badge al-badge-verified px-3 py-2 js-step-badge" data-step="1" data-i18n="checkout.step_1">1. Pilih Jadwal &amp; Detail</span>
        <span class="al-badge al-badge-cream px-3 py-2 js-step-badge" data-step="2" data-i18n="checkout.step_2">2. Pembayaran</span>
        <span class="al-badge al-badge-cream px-3 py-2 js-step-badge" data-step="3" data-i18n="checkout.step_3">3. Konfirmasi Booking</span>
      </div>
    </div>
  </section>

  <section class="py-4 py-lg-5">
    <div class="container">
      <div class="row g-4">

        <!-- Kolom utama -->
        <div class="col-lg-8">

          <!-- LANGKAH 1: JADWAL & DETAIL -->
          <div id="coStep1" class="al-card p-4">
            <h2 class="h5 text-al-primary mb-3"><i class="bi bi-calendar2-check me-2"></i>Pilih Tanggal, Jam &amp; Detail Tur</h2>

            <div class="alert alert-light border border-al small d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
              <div><i class="bi bi-clock-history text-al-primary me-1"></i><strong data-i18n="checkout.timezone_note">Zona Waktu Destinasi</strong>: <span id="coTimezoneText" class="fw-bold text-al-primary">{{ $timezoneLabel }}</span></div>
              <div class="text-al-muted">Waktu perangkat Anda: <span id="coLocalTz"></span></div>
            </div>

            <!-- Durasi dipilih lebih dulu karena memengaruhi ketersediaan -->
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="al-label" for="coDuration">Durasi Tur</label>
                <select id="coDuration" class="al-select">
                  @foreach ($durations as $hours)
                    <option value="{{ $hours }}" @selected($hours === 4)>{{ $hours }} Jam</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="al-label" for="coGuests">Jumlah Peserta</label>
                <select id="coGuests" class="al-select">
                  @for ($i = 1; $i <= $maxGuests; $i++)
                    <option value="{{ $i }}" @selected($i === 2)>{{ $i }} Peserta</option>
                  @endfor
                </select>
              </div>
            </div>

            <!-- Kalender ketersediaan dari backend (mencegah double booking) -->
            <div class="mb-4">
              <label class="al-label">Kalender Ketersediaan Pemandu (tanggal penuh/libur tidak dapat dipilih)</label>
              <div id="coCalendarGrid" class="row row-cols-2 row-cols-sm-4 row-cols-md-7 g-2">
                <div class="col-12 small text-al-muted">Memuat ketersediaan...</div>
              </div>
              <input type="hidden" id="coDateVal" value="">
            </div>

            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="al-label" for="coStartTime">Jam Mulai Tur</label>
                <select id="coStartTime" class="al-select" disabled>
                  <option value="">Pilih tanggal terlebih dahulu</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="al-label" for="coMeetingPoint">Titik Temu / Hotel</label>
                <input type="text" id="coMeetingPoint" class="al-input" maxlength="255" placeholder="Contoh: Lobby Hotel / Pusat Kota" required>
              </div>
              <div class="col-12">
                <label class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-al-cream-soft border border-al" style="cursor:pointer;">
                  <span class="small fw-semibold"><i class="bi bi-car-front me-2 text-al-primary"></i>Tambah Layanan Mobil AC + BBM (+Rp {{ number_format($transportFee, 0, ',', '.') }}/hari)</span>
                  <input type="checkbox" id="coAddonCheck" class="form-check-input m-0">
                </label>
              </div>
              <div class="col-12">
                <label class="al-label" for="coNotes">Catatan Khusus / Minat Perjalanan (Opsional)</label>
                <textarea id="coNotes" rows="2" maxlength="1000" class="al-textarea" placeholder="Contoh: Ingin fokus ke fotografi, makanan vegetarian, atau membawa anak-anak..."></textarea>
              </div>
            </div>

            <div id="coStep1Error" class="alert alert-danger small py-2 d-none" role="alert"></div>

            <div class="p-3 rounded-3 bg-al-sage-soft small text-al-primary mb-4" data-i18n="checkout.cancel_policy">
              Kebijakan Pembatalan: Gratis pembatalan hingga 48 jam sebelum tur dimulai (refund 100%). Pembatalan 24–48 jam sebelum jadwal mendapat refund 50%. Kurang dari 24 jam tidak ada refund.
            </div>

            <div class="d-flex justify-content-between align-items-center">
              <a href="{{ url('/guides') }}" class="btn btn-al-cream">Kembali</a>
              <button type="button" id="coGoStep2Btn" class="btn btn-al-primary px-4" disabled>
                <span data-i18n="checkout.continue_payment">Lanjutkan ke Pembayaran</span> <i class="bi bi-arrow-right"></i>
              </button>
            </div>
          </div>

          <!-- LANGKAH 2: PEMBAYARAN -->
          <div id="coStep2" class="al-card p-4 d-none">
            <h2 class="h5 text-al-primary mb-2"><i class="bi bi-credit-card-2-front me-2"></i>Pembayaran</h2>

            <div class="alert alert-warning border-0 small py-2 mb-3">
              <i class="bi bi-hourglass-split me-1"></i>
              Jadwal Anda ditahan selama <strong id="coHoldTimer">--:--</strong>.
              Jika pembayaran belum selesai, jadwal dilepas otomatis.
            </div>

            @if (config('payment.simulator_enabled'))
              <div class="alert alert-info border-0 small py-2 mb-4">
                <i class="bi bi-info-circle-fill me-1"></i>
                <strong>Mode simulasi:</strong> tidak terhubung ke bank/gateway sungguhan dan tidak ada dana yang dipotong.
                Status pembayaran tetap diproses server lewat notifikasi bertanda tangan, bukan karena tombol ditekan.
              </div>
            @endif

            <!-- Pilih metode -->
            <div id="coMethodsBox">
              <div class="d-flex flex-column gap-2 mb-4">
                @foreach ($methods as $key => $method)
                  <label class="p-3 rounded-3 border border-al {{ $loop->first ? 'bg-al-cream-soft' : 'bg-white' }} d-flex align-items-center gap-3" style="cursor:pointer;">
                    <input type="radio" name="coPayMethod" value="{{ $key }}" class="form-check-input m-0" @checked($loop->first)>
                    <i class="bi {{ $method['type'] === 'qr' ? 'bi-qr-code-scan' : ($method['type'] === 'va' ? 'bi-bank' : 'bi-credit-card') }} fs-4 text-al-primary"></i>
                    <div>
                      <div class="fw-bold small">{{ $method['label'] }}</div>
                      <div class="text-al-muted" style="font-size:12px;">{{ $method['description'] }}</div>
                    </div>
                  </label>
                @endforeach
              </div>

              <div class="form-check mb-4">
                <input type="checkbox" id="coAgreePolicy" class="form-check-input">
                <label class="form-check-label small text-al-muted" for="coAgreePolicy">
                  Saya memahami ketentuan layanan dan kebijakan pembatalan ARAHLOCAL.
                </label>
              </div>
            </div>

            <!-- Instruksi pembayaran (muncul setelah tagihan dibuat) -->
            <div id="coPaymentPanel" class="d-none">
              <div class="p-4 rounded-4 bg-al-cream mb-3">
                <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Metode</span><strong id="coPayMethodLabel">-</strong></div>
                <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Kode Pembayaran</span><strong id="coPayCode">-</strong></div>
                <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Total Tagihan</span><strong id="coPayAmount" class="text-al-primary">-</strong></div>
                <div id="coPayInstruction" class="mt-3"></div>
              </div>

              <div class="d-flex align-items-center gap-2 small text-al-muted mb-3">
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Menunggu konfirmasi pembayaran dari penyedia pembayaran...
              </div>

              <div id="coSimBox" class="p-3 rounded-3 border border-warning bg-white mb-3 d-none">
                <div class="small fw-semibold mb-1"><i class="bi bi-tools me-1"></i>Alat simulasi (hanya demo)</div>
                <div class="small text-al-muted mb-2">Di produksi, status ini dikirim otomatis oleh gateway lewat webhook.</div>
                <div class="d-flex flex-wrap gap-2">
                  <button type="button" id="coSimSuccessBtn" class="btn btn-al-primary btn-sm"><i class="bi bi-check-circle"></i> Simulasikan pembayaran berhasil</button>
                  <button type="button" id="coSimFailBtn" class="btn btn-outline-danger btn-sm"><i class="bi bi-x-circle"></i> Simulasikan pembayaran gagal</button>
                </div>
              </div>

              <button type="button" id="coChangeMethodBtn" class="btn btn-al-cream btn-sm"><i class="bi bi-arrow-repeat"></i> Ganti metode pembayaran</button>
            </div>

            <div id="coStep2Error" class="alert alert-danger small py-2 mt-3 d-none" role="alert"></div>

            <div class="d-flex justify-content-between align-items-center mt-4">
              <button type="button" id="coBackStep1Btn" class="btn btn-al-cream"><i class="bi bi-arrow-left"></i> Ubah Jadwal</button>
              <button type="button" id="coConfirmPayBtn" class="btn btn-al-primary px-4">
                <i class="bi bi-shield-check"></i> <span>Buat Tagihan Pembayaran</span>
              </button>
            </div>
          </div>

          <!-- LANGKAH 3: KONFIRMASI -->
          <div id="coStep3" class="al-card p-5 text-center d-none">
            <div class="al-kpi-icon mx-auto mb-3" style="width:72px;height:72px;font-size:34px;background:#E6F4EC;">
              <i class="bi bi-patch-check-fill"></i>
            </div>
            <h2 class="h3 text-al-primary mb-2" data-i18n="checkout.confirmed_title">Booking Berhasil Dikonfirmasi!</h2>
            <p class="text-al-muted mx-auto mb-4" style="max-width:480px;">
              Pembayaran Anda telah diterima dan booking dikonfirmasi. Detail lengkap tersedia di halaman Riwayat Booking.
            </p>
            <div class="p-4 rounded-4 bg-al-cream text-start mx-auto mb-4" style="max-width:460px;">
              <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Kode Booking:</span><strong id="coDoneCode" class="text-al-primary">-</strong></div>
              <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Pemandu:</span><strong id="coDoneGuide">-</strong></div>
              <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Jadwal:</span><strong id="coDoneSchedule">-</strong></div>
              <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Metode:</span><strong id="coDoneMethod">-</strong></div>
              <div class="d-flex justify-content-between fw-bold text-al-primary pt-2 mt-2 border-top border-al"><span>Total Dibayar:</span><span id="coDoneTotal">Rp 0</span></div>
            </div>
            <div class="d-flex justify-content-center flex-wrap gap-2">
              <a id="coDoneDetailLink" href="{{ url('/bookings') }}" class="btn btn-al-primary px-4">Lihat Detail Booking</a>
              <a href="{{ url('/bookings') }}" class="btn btn-al-outline px-4">Riwayat Booking</a>
            </div>
          </div>
        </div>

        <!-- Ringkasan -->
        <div class="col-lg-4">
          <div class="al-card p-4 al-sticky-panel" style="position:sticky;top:92px;">
            <h6 class="fw-bold text-al-primary mb-3 pb-2 border-bottom border-al">Ringkasan Pemesanan</h6>
            <div class="d-flex align-items-center gap-3 mb-3">
              <img id="coGuidePhoto" src="{{ $photo }}" onerror="this.onerror=null;this.src='{{ \App\Support\BookingLabels::fallbackPhoto() }}'" alt="{{ $guide->display_name }}" class="rounded-3" style="width:62px;height:62px;object-fit:cover;">
              <div>
                <div id="coGuideName" class="fw-bold text-al-primary">{{ $guide->display_name }}</div>
                <div id="coGuideRegion" class="small text-al-muted">{{ $guide->region_label }}</div>
                @if ($ratingAverage)
                  <div class="small"><i class="bi bi-star-fill al-rating-star me-1"></i><strong>{{ number_format($ratingAverage, 2) }}</strong></div>
                @endif
              </div>
            </div>

            <div class="small d-flex flex-column gap-2 py-3 border-top border-bottom border-al mb-3">
              <div class="d-flex justify-content-between"><span class="text-al-muted">Tanggal:</span><strong id="coSumDate">-</strong></div>
              <div class="d-flex justify-content-between"><span class="text-al-muted">Jam:</span><strong id="coSumTime">-</strong></div>
              <div class="d-flex justify-content-between"><span class="text-al-muted">Durasi:</span><strong id="coSumDuration">-</strong></div>
              <div class="d-flex justify-content-between"><span class="text-al-muted">Peserta:</span><strong id="coSumGuests">-</strong></div>
            </div>

            <div class="small d-flex flex-column gap-2">
              <div class="d-flex justify-content-between"><span class="text-al-muted">Tarif Pemandu</span><span id="coSumGuideFee">-</span></div>
              <div class="d-flex justify-content-between"><span class="text-al-muted">Biaya Layanan ({{ $serviceFeePercent }}%)</span><span id="coSumPlatformFee">-</span></div>
              <div id="coSumAddonRow" class="d-flex justify-content-between d-none"><span class="text-al-muted">Transportasi AC</span><span id="coSumAddonFee">-</span></div>
              <div class="d-flex justify-content-between align-items-baseline pt-2 mt-2 border-top border-al">
                <strong class="text-al-primary">Total Pembayaran</strong>
                <div class="text-end">
                  <div id="coSumTotal" class="h5 mb-0 text-al-primary">-</div>
                  <div id="coSumUSD" class="text-al-muted" style="font-size:11px;"></div>
                </div>
              </div>
              <div class="text-al-muted" style="font-size:11px;">Harga dihitung oleh server dan final saat booking dibuat.</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
  window.ARAH_BOOKING = @json($bootstrap);
</script>
<script src="{{ asset('js/booking-utils.js') }}"></script>
<script src="{{ asset('js/booking.js') }}"></script>
@endpush
