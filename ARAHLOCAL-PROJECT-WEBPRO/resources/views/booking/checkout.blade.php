@extends('layouts.app')

@section('title', 'Pemesanan & Simulasi Pembayaran — ARAHLOCAL')

@section('content')
<div id="alCheckoutRoot" data-guide-id="{{ $guideId ?? '1' }}">
  <section class="bg-al-cream border-bottom border-al py-4">
    <div class="container">
      <nav aria-label="breadcrumb" class="mb-2">
        <ol class="breadcrumb small mb-0">
          <li class="breadcrumb-item"><a href="{{ url('/') }}" data-i18n="nav.home">Beranda</a></li>
          <li class="breadcrumb-item"><a href="{{ url('/guides') }}" data-i18n="nav.find_guide">Cari Pemandu</a></li>
          <li class="breadcrumb-item active" data-i18n="checkout.title">Pemesanan &amp; Pembayaran</li>
        </ol>
      </nav>
      <h1 class="h2 text-al-primary mb-3" data-i18n="checkout.title">Pemesanan &amp; Simulasi Pembayaran</h1>

      <!-- 3-Step Indicator -->
      <div class="d-flex flex-wrap gap-2">
        <span class="al-badge al-badge-verified px-3 py-2 js-step-badge" data-step="1" data-i18n="checkout.step_1">1. Pilih Jadwal &amp; Detail</span>
        <span class="al-badge al-badge-cream px-3 py-2 js-step-badge" data-step="2" data-i18n="checkout.step_2">2. Simulasi Pembayaran</span>
        <span class="al-badge al-badge-cream px-3 py-2 js-step-badge" data-step="3" data-i18n="checkout.step_3">3. Konfirmasi Booking</span>
      </div>
    </div>
  </section>

  <section class="py-4 py-lg-5">
    <div class="container">
      <div class="row g-4">
        <!-- Main Steps Column -->
        <div class="col-lg-8">
          <!-- STEP 1: SCHEDULE & DETAILS -->
          <div id="coStep1" class="al-card p-4">
            <h2 class="h5 text-al-primary mb-3"><i class="bi bi-calendar2-check me-2"></i>Pilih Tanggal, Slot Waktu &amp; Detail Tur</h2>

            <div class="alert alert-light border border-al small d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
              <div><i class="bi bi-clock-history text-al-primary me-1"></i><strong data-i18n="checkout.timezone_note">Zona Waktu Destinasi</strong>: <span id="coTimezoneText" class="fw-bold text-al-primary">WITA (UTC+8)</span></div>
              <div class="text-al-muted">Waktu perangkat Anda: <span id="coLocalTz"></span></div>
            </div>

            <!-- Interactive Calendar Pills (Mencegah Double-Booking) -->
            <div class="mb-4">
              <label class="al-label">Kalender Ketersediaan Pemandu (Tanggal Terisi Tidak Dapat Dipilih)</label>
              <div id="coCalendarGrid" class="row row-cols-2 row-cols-sm-4 row-cols-md-7 g-2"></div>
              <input type="hidden" id="coDateVal" value="2026-12-12">
            </div>

            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <label class="al-label" for="coStartTime">Waktu Mulai Tur</label>
                <select id="coStartTime" class="al-select">
                  <option value="07:00">07:00 (Pagi / Sunrise)</option>
                  <option value="08:00" selected>08:00 (Pagi Standar)</option>
                  <option value="09:00">09:00 (Santai)</option>
                  <option value="13:00">13:00 (Sesi Siang)</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="al-label" for="coDuration">Durasi Tur</label>
                <select id="coDuration" class="al-select">
                  <option value="2">2 Jam (Tur Singkat)</option>
                  <option value="4" selected>4 Jam (Half Day)</option>
                  <option value="6">6 Jam (Extended)</option>
                  <option value="8">8 Jam (Full Day)</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="al-label" for="coGuests">Jumlah Peserta</label>
                <select id="coGuests" class="al-select">
                  <option value="1">1 Peserta (Solo)</option>
                  <option value="2" selected>2 Peserta</option>
                  <option value="3">3 Peserta</option>
                  <option value="4">4 Peserta</option>
                  <option value="5">5 Peserta</option>
                  <option value="6">6 Peserta (Maksimal)</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="al-label" for="coMeetingPoint">Titik Temu / Hotel</label>
                <input type="text" id="coMeetingPoint" class="al-input" value="Lobby Hotel / Pusat Kota" required>
              </div>
              <div class="col-12">
                <label class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-al-cream-soft border border-al" style="cursor:pointer;">
                  <span class="small fw-semibold"><i class="bi bi-car-front me-2 text-al-primary"></i>Tambah Layanan Mobil AC + BBM (+Rp 400.000/hari)</span>
                  <input type="checkbox" id="coAddonCheck" class="form-check-input m-0">
                </label>
              </div>
              <div class="col-12">
                <label class="al-label" for="coNotes">Catatan Khusus / Minat Perjalanan (Opsional)</label>
                <textarea id="coNotes" rows="2" class="al-textarea" placeholder="Contoh: Ingin fokus ke fotografi, makanan vegetarian, atau membawa anak-anak..."></textarea>
              </div>
            </div>

            <div class="p-3 rounded-3 bg-al-sage-soft small text-al-primary mb-4" data-i18n="checkout.cancel_policy">
              Kebijakan Pembatalan: Gratis pembatalan hingga 48 jam sebelum tur dimulai (refund 100%). Pembatalan 24–48 jam sebelum jadwal mendapat refund 50%.
            </div>

            <div class="d-flex justify-content-between align-items-center">
              <a href="{{ url('/guides') }}" class="btn btn-al-cream">Kembali</a>
              <button type="button" id="coGoStep2Btn" class="btn btn-al-primary px-4">
                <span data-i18n="checkout.continue_payment">Lanjutkan ke Pembayaran</span> <i class="bi bi-arrow-right"></i>
              </button>
            </div>
          </div>

          <!-- STEP 2: PAYMENT SIMULATION -->
          <div id="coStep2" class="al-card p-4 d-none">
            <h2 class="h5 text-al-primary mb-2"><i class="bi bi-credit-card-2-front me-2"></i>Simulasi Metode Pembayaran</h2>
            <div class="alert alert-warning border-0 small py-2 mb-4">
              <i class="bi bi-info-circle-fill me-1"></i>
              <strong>Catatan Simulasi:</strong> Halaman ini adalah simulasi antarmuka frontend. Tidak terhubung ke Stripe, Midtrans, maupun bank sungguhan. Tidak ada dana yang dipotong.
            </div>

            <div class="d-flex flex-column gap-2 mb-4">
              <label class="p-3 rounded-3 border border-al bg-al-cream-soft d-flex align-items-center gap-3" style="cursor:pointer;">
                <input type="radio" name="coPayMethod" value="QRIS / E-Wallet (Simulasi)" class="form-check-input m-0" checked>
                <i class="bi bi-qr-code-scan fs-4 text-al-primary"></i>
                <div>
                  <div class="fw-bold small">QRIS / GoPay / OVO / Dana (Simulasi)</div>
                  <div class="text-al-muted" style="font-size:12px;">Verifikasi instan untuk wisatawan domestik</div>
                </div>
              </label>
              <label class="p-3 rounded-3 border border-al bg-white d-flex align-items-center gap-3" style="cursor:pointer;">
                <input type="radio" name="coPayMethod" value="Virtual Account Bank (Simulasi)" class="form-check-input m-0">
                <i class="bi bi-bank fs-4 text-al-primary"></i>
                <div>
                  <div class="fw-bold small">Virtual Account BCA / Mandiri / BNI (Simulasi)</div>
                  <div class="text-al-muted" style="font-size:12px;">Transfer bank lokal tanpa biaya tambahan</div>
                </div>
              </label>
              <label class="p-3 rounded-3 border border-al bg-white d-flex align-items-center gap-3" style="cursor:pointer;">
                <input type="radio" name="coPayMethod" value="Kartu Kredit / Debit Internasional (Simulasi)" class="form-check-input m-0">
                <i class="bi bi-credit-card fs-4 text-al-primary"></i>
                <div>
                  <div class="fw-bold small">Visa / Mastercard / Internasional (Simulasi)</div>
                  <div class="text-al-muted" style="font-size:12px;">Mendukung wisatawan mancanegara (estimasi USD)</div>
                </div>
              </label>
            </div>

            <div class="form-check mb-4">
              <input type="checkbox" id="coAgreePolicy" class="form-check-input" checked>
              <label class="form-check-label small text-al-muted" for="coAgreePolicy">
                Saya memahami ketentuan layanan dan kebijakan pembatalan ARAHLOCAL.
              </label>
            </div>

            <div class="d-flex justify-content-between align-items-center">
              <button type="button" id="coBackStep1Btn" class="btn btn-al-cream"><i class="bi bi-arrow-left"></i> Ubah Jadwal</button>
              <button type="button" id="coConfirmPayBtn" class="btn btn-al-primary px-4">
                <i class="bi bi-shield-check"></i> <span data-i18n="checkout.pay_now">Konfirmasi Pembayaran (Simulasi)</span>
              </button>
            </div>
          </div>

          <!-- STEP 3: BOOKING CONFIRMATION -->
          <div id="coStep3" class="al-card p-5 text-center d-none">
            <div class="al-kpi-icon mx-auto mb-3" style="width:72px;height:72px;font-size:34px;background:#E6F4EC;">
              <i class="bi bi-patch-check-fill"></i>
            </div>
            <h2 class="h3 text-al-primary mb-2" data-i18n="checkout.confirmed_title">Booking Berhasil Dikonfirmasi!</h2>
            <p class="text-al-muted mx-auto mb-4" style="max-width:480px;" data-i18n="checkout.confirmed_desc">
              Reservasi simulasi Anda telah tercatat. Anda dapat memantau detailnya di halaman Riwayat Booking atau langsung chat dengan pemandu.
            </p>
            <div class="p-4 rounded-4 bg-al-cream text-start mx-auto mb-4" style="max-width:460px;">
              <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Kode Booking:</span><strong id="coDoneCode" class="text-al-primary">BOOK-ARH-00000</strong></div>
              <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Pemandu:</span><strong id="coDoneGuide">-</strong></div>
              <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Jadwal:</span><strong id="coDoneSchedule">-</strong></div>
              <div class="d-flex justify-content-between small mb-2"><span class="text-al-muted">Metode:</span><strong id="coDoneMethod">-</strong></div>
              <div class="d-flex justify-content-between fw-bold text-al-primary pt-2 mt-2 border-top border-al"><span>Total Dibayar (Simulasi):</span><span id="coDoneTotal">Rp 0</span></div>
            </div>
            <div class="d-flex justify-content-center flex-wrap gap-2">
              <a href="{{ url('/bookings') }}" class="btn btn-al-primary px-4">Lihat Riwayat Booking</a>
              <button type="button" id="coDoneChatBtn" class="btn btn-al-outline px-4" data-open-chat="1"><i class="bi bi-chat-dots"></i> Chat Pemandu</button>
            </div>
          </div>
        </div>

        <!-- RIGHT SUMMARY CARD -->
        <div class="col-lg-4">
          <div class="al-card p-4 al-sticky-panel" style="position:sticky;top:92px;">
            <h6 class="fw-bold text-al-primary mb-3 pb-2 border-bottom border-al">Ringkasan Pemesanan</h6>
            <div class="d-flex align-items-center gap-3 mb-3">
              <img id="coGuidePhoto" src="{{ asset('images/guides/guide-wayan.jpg') }}" alt="Guide" class="rounded-3" style="width:62px;height:62px;object-fit:cover;">
              <div>
                <div id="coGuideName" class="fw-bold text-al-primary">I Wayan Sudarma</div>
                <div id="coGuideRegion" class="small text-al-muted">Ubud &amp; Gianyar, Bali</div>
                <div class="small"><i class="bi bi-star-fill al-rating-star me-1"></i><strong id="coGuideRating">4.98</strong></div>
              </div>
            </div>

            <div class="small d-flex flex-column gap-2 py-3 border-top border-bottom border-al mb-3">
              <div class="d-flex justify-content-between"><span class="text-al-muted">Tanggal:</span><strong id="coSumDate">2026-12-12</strong></div>
              <div class="d-flex justify-content-between"><span class="text-al-muted">Slot Waktu:</span><strong id="coSumTime">08:00 - 12:00</strong></div>
              <div class="d-flex justify-content-between"><span class="text-al-muted">Durasi:</span><strong id="coSumDuration">4 jam</strong></div>
              <div class="d-flex justify-content-between"><span class="text-al-muted">Peserta:</span><strong id="coSumGuests">2 orang</strong></div>
            </div>

            <div class="small d-flex flex-column gap-2">
              <div class="d-flex justify-content-between"><span class="text-al-muted">Tarif Pemandu</span><span id="coSumGuideFee">Rp 1.000.000</span></div>
              <div class="d-flex justify-content-between"><span class="text-al-muted">Biaya Layanan (5%)</span><span id="coSumPlatformFee">Rp 50.000</span></div>
              <div id="coSumAddonRow" class="d-flex justify-content-between d-none"><span class="text-al-muted">Transportasi AC</span><span>Rp 400.000</span></div>
              <div class="d-flex justify-content-between align-items-baseline pt-2 mt-2 border-top border-al">
                <strong class="text-al-primary">Total Pembayaran</strong>
                <div class="text-end">
                  <div id="coSumTotal" class="h5 mb-0 text-al-primary">Rp 1.050.000</div>
                  <div id="coSumUSD" class="text-al-muted" style="font-size:11px;">~$66 USD</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/booking.js') }}"></script>
@endpush
