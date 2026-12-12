@extends('layouts.dashboard')

@section('title', 'Dashboard Administrator — ARAHLOCAL')
@section('role_badge', 'Admin')
@section('topbar_title', 'Dashboard Administrator')
@section('topbar_title_i18n', 'data-i18n="dash.admin_title"')
@section('topbar_subtitle', 'Panel Pengawasan Platform ARAHLOCAL (Simulasi Frontend)')

@section('sidebar_menu')
  <button type="button" class="al-sidebar-link active js-ad-nav" data-section="overview"><i class="bi bi-speedometer2"></i><span data-i18n="dash.menu_overview">Dashboard</span></button>
  <button type="button" class="al-sidebar-link js-ad-nav" data-section="users"><i class="bi bi-people"></i><span data-i18n="dash.admin_users">Manajemen Pengguna</span></button>
  <button type="button" class="al-sidebar-link js-ad-nav" data-section="verification"><i class="bi bi-patch-check"></i><span data-i18n="dash.admin_verify">Verifikasi Tour Guide</span></button>
  <button type="button" class="al-sidebar-link js-ad-nav" data-section="guides"><i class="bi bi-compass"></i><span data-i18n="dash.admin_guides">Manajemen Tour Guide</span></button>
  <button type="button" class="al-sidebar-link js-ad-nav" data-section="bookings"><i class="bi bi-calendar2-range"></i><span data-i18n="dash.admin_bookings">Manajemen Booking</span></button>
  <button type="button" class="al-sidebar-link js-ad-nav" data-section="transactions"><i class="bi bi-cash-stack"></i><span data-i18n="dash.admin_tx">Manajemen Transaksi</span></button>
  <button type="button" class="al-sidebar-link js-ad-nav" data-section="reports"><i class="bi bi-flag"></i><span data-i18n="dash.admin_reports">Laporan &amp; Keluhan</span></button>
@endsection

@section('topbar_actions')
  <button type="button" id="adResetDemoBtn" class="btn btn-al-cream btn-sm" title="Reset data simulasi lokal"><i class="bi bi-arrow-counterclockwise"></i> Reset Demo</button>
@endsection

@section('content')
<!-- OVERVIEW -->
<div id="adSecOverview" class="js-ad-sec">
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-4 col-xl">
      <div class="al-kpi-card">
        <div class="small text-al-muted mb-1">Total Pengguna</div>
        <div class="h3 mb-0 text-al-primary" id="adKpiUsers">0</div>
      </div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
      <div class="al-kpi-card">
        <div class="small text-al-muted mb-1">Total Tour Guide</div>
        <div class="h3 mb-0 text-al-primary" id="adKpiGuides">10</div>
      </div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
      <div class="al-kpi-card">
        <div class="small text-al-muted mb-1">Menunggu Verifikasi</div>
        <div class="h3 mb-0 text-al-accent" id="adKpiPendingVer">0</div>
      </div>
    </div>
    <div class="col-6 col-lg-6 col-xl">
      <div class="al-kpi-card">
        <div class="small text-al-muted mb-1">Total Booking</div>
        <div class="h3 mb-0 text-al-primary" id="adKpiBookings">0</div>
      </div>
    </div>
    <div class="col-12 col-lg-6 col-xl">
      <div class="al-kpi-card">
        <div class="small text-al-muted mb-1">Volume Transaksi (Simulasi)</div>
        <div class="h4 mb-0 text-al-primary" id="adKpiTxVol">Rp 0</div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="al-card p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0 text-al-primary">Antrean Verifikasi Terbaru</h5>
          <button type="button" class="btn btn-al-cream btn-sm js-ad-jump" data-section="verification">Kelola Verifikasi</button>
        </div>
        <div id="adOverviewVerList" class="d-flex flex-column gap-2"></div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="al-card p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0 text-al-primary">Aktivitas &amp; Laporan Terbaru</h5>
          <button type="button" class="btn btn-al-cream btn-sm js-ad-jump" data-section="reports">Lihat Laporan</button>
        </div>
        <div id="adOverviewActivity" class="d-flex flex-column gap-2 small"></div>
      </div>
    </div>
  </div>
</div>

<!-- USER MANAGEMENT -->
<div id="adSecUsers" class="js-ad-sec d-none">
  <div class="al-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <h5 class="mb-0 text-al-primary">Manajemen Pengguna</h5>
      <input type="text" id="adUserSearch" class="al-input py-1" style="max-width:260px;" placeholder="Cari nama atau email...">
    </div>
    <div class="table-responsive">
      <table class="table align-middle small mb-0">
        <thead class="table-light">
          <tr><th>ID</th><th>Nama</th><th>Role</th><th>Email</th><th>Kota</th><th>Status</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody id="adUsersTable"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- TOUR GUIDE VERIFICATION -->
<div id="adSecVerification" class="js-ad-sec d-none">
  <div class="al-card p-4">
    <h5 class="text-al-primary mb-1">Verifikasi Pendaftaran Tour Guide</h5>
    <p class="small text-al-muted mb-3">Tinjau dokumen KTP dan lisensi pemandu lokal sebelum profil tampil terverifikasi (simulasi frontend).</p>
    <div class="table-responsive">
      <table class="table align-middle small mb-0">
        <thead class="table-light">
          <tr><th>Pendaftar</th><th>Wilayah</th><th>Dokumen &amp; Lisensi</th><th>Tanggal</th><th>Status</th><th class="text-end">Keputusan</th></tr>
        </thead>
        <tbody id="adVerifyTable"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- TOUR GUIDE MANAGEMENT -->
<div id="adSecGuides" class="js-ad-sec d-none">
  <div class="al-card p-4">
    <h5 class="text-al-primary mb-3">Daftar Seluruh Tour Guide</h5>
    <div class="table-responsive">
      <table class="table align-middle small mb-0">
        <thead class="table-light">
          <tr><th>Pemandu</th><th>Wilayah</th><th>Lisensi</th><th>Tarif/Jam</th><th>Rating</th><th>Verifikasi</th><th class="text-end">Profil</th></tr>
        </thead>
        <tbody id="adGuidesTable"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- BOOKING MANAGEMENT -->
<div id="adSecBookings" class="js-ad-sec d-none">
  <div class="al-card p-4">
    <h5 class="text-al-primary mb-3">Monitoring Seluruh Booking</h5>
    <div class="table-responsive">
      <table class="table align-middle small mb-0">
        <thead class="table-light">
          <tr><th>Booking ID</th><th>Wisatawan</th><th>Tour Guide</th><th>Jadwal</th><th>Total</th><th>Status</th></tr>
        </thead>
        <tbody id="adBookingsTable"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- TRANSACTION MANAGEMENT -->
<div id="adSecTransactions" class="js-ad-sec d-none">
  <div class="al-card p-4">
    <h5 class="text-al-primary mb-3">Manajemen Transaksi &amp; Refund (Simulasi)</h5>
    <div class="table-responsive">
      <table class="table align-middle small mb-0">
        <thead class="table-light">
          <tr><th>Booking ID</th><th>Metode Pembayaran</th><th>Nominal</th><th>Biaya Platform</th><th>Status Pembayaran</th></tr>
        </thead>
        <tbody id="adTxTable"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- REPORTS & COMPLAINTS -->
<div id="adSecReports" class="js-ad-sec d-none">
  <div class="al-card p-4">
    <h5 class="text-al-primary mb-3">Laporan &amp; Keluhan Pengguna</h5>
    <div class="table-responsive">
      <table class="table align-middle small mb-0">
        <thead class="table-light">
          <tr><th>ID</th><th>Pelapor</th><th>Pihak / Subjek</th><th>Deskripsi</th><th>Status</th><th class="text-end">Tindakan</th></tr>
        </thead>
        <tbody id="adReportsTable"></tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin-dashboard.js') }}"></script>
@endpush
