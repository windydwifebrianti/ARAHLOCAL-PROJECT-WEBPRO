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
        <p class="text-al-muted mb-0" data-i18n="bookings.subtitle">Pantau status reservasi aktif, lihat ringkasan pembayaran simulasi, atau berikan ulasan untuk perjalanan yang telah selesai.</p>
      </div>
      <a href="{{ url('/guides') }}" class="btn btn-al-primary btn-sm">
        <i class="bi bi-plus-lg"></i> <span data-i18n="nav.find_guide">Cari Pemandu Baru</span>
      </a>
    </div>
  </div>
</section>

<section class="py-4 py-lg-5">
  <div class="container">
    <!-- Filter Tabs -->
    <div class="al-tabs mb-4" role="tablist">
      <button type="button" class="al-tab-btn active js-bk-filter" data-status="all" data-i18n="bookings.filter_all">Semua</button>
      <button type="button" class="al-tab-btn js-bk-filter" data-status="pending" data-i18n="bookings.filter_pending">Menunggu</button>
      <button type="button" class="al-tab-btn js-bk-filter" data-status="confirmed" data-i18n="bookings.filter_confirmed">Dikonfirmasi</button>
      <button type="button" class="al-tab-btn js-bk-filter" data-status="completed" data-i18n="bookings.filter_completed">Selesai</button>
      <button type="button" class="al-tab-btn js-bk-filter" data-status="cancelled" data-i18n="bookings.filter_cancelled">Dibatalkan</button>
    </div>

    <div id="alBookingsContainer" class="d-flex flex-column gap-3"></div>
  </div>
</section>

<!-- Modal Detail Booking -->
<div class="modal fade" id="bkDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
      <div class="modal-header bg-al-primary text-white">
        <h6 class="modal-title fw-bold text-white"><i class="bi bi-receipt me-2"></i>Detail Pemesanan &amp; E-Invoice (Simulasi)</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4" id="bkDetailBody"></div>
      <div class="modal-footer bg-al-cream-soft border-top border-al">
        <button type="button" class="btn btn-al-cream btn-sm" data-bs-dismiss="modal" data-i18n="common.close">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Pembatalan Booking -->
<div class="modal fade" id="bkCancelModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-danger text-white">
        <h6 class="modal-title fw-bold text-white"><i class="bi bi-x-circle me-2"></i>Batalkan Reservasi (Simulasi)</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <p class="small text-al-muted mb-2">Anda akan membatalkan booking <strong id="bkCancelCode"></strong>.</p>
        <div class="p-3 rounded-3 bg-al-cream small mb-3" data-i18n="checkout.cancel_policy">
          Kebijakan Pembatalan: Gratis pembatalan hingga 48 jam sebelum tur dimulai (refund 100%).
        </div>
        <label class="al-label" for="bkCancelReason">Alasan Pembatalan</label>
        <textarea id="bkCancelReason" rows="2" class="al-textarea" placeholder="Contoh: Perubahan jadwal penerbangan..."></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-al-cream btn-sm" data-bs-dismiss="modal">Kembali</button>
        <button type="button" id="bkConfirmCancelBtn" class="btn btn-al-danger btn-sm">Ya, Batalkan &amp; Ajukan Refund</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Rating & Review -->
<div class="modal fade" id="bkReviewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg">
      <div class="modal-header bg-al-cream border-bottom border-al">
        <h6 class="modal-title fw-bold text-al-primary"><i class="bi bi-star-fill al-rating-star me-2"></i>Berikan Rating &amp; Ulasan</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="bkReviewForm">
        <div class="modal-body p-4">
          <div class="small text-al-muted mb-3">Bagikan pengalaman perjalanan Anda bersama <strong id="bkReviewGuideName" class="text-al-primary"></strong>.</div>
          <div class="mb-3">
            <label class="al-label">Pilih Rating</label>
            <div class="d-flex gap-2 fs-3" id="bkStarPicker">
              <i class="bi bi-star-fill al-rating-star js-star-pick" data-val="1" style="cursor:pointer;"></i>
              <i class="bi bi-star-fill al-rating-star js-star-pick" data-val="2" style="cursor:pointer;"></i>
              <i class="bi bi-star-fill al-rating-star js-star-pick" data-val="3" style="cursor:pointer;"></i>
              <i class="bi bi-star-fill al-rating-star js-star-pick" data-val="4" style="cursor:pointer;"></i>
              <i class="bi bi-star-fill al-rating-star js-star-pick" data-val="5" style="cursor:pointer;"></i>
            </div>
            <input type="hidden" id="bkReviewRatingVal" value="5">
          </div>
          <div class="mb-2">
            <label class="al-label" for="bkReviewText">Ulasan Anda</label>
            <textarea id="bkReviewText" rows="3" class="al-textarea" placeholder="Ceritakan keramahan pemandu, rute, dan pengalaman terbaik Anda..." required></textarea>
          </div>
        </div>
        <div class="modal-footer bg-al-cream-soft">
          <button type="button" class="btn btn-al-cream btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-al-primary btn-sm">Kirim Ulasan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/bookings.js') }}"></script>
@endpush
