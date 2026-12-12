@extends('layouts.dashboard')

@section('title', 'Dashboard Tour Guide — ARAHLOCAL')
@section('role_badge', 'Tour Guide')
@section('topbar_title', 'Dashboard Pemandu Lokal')
@section('topbar_title_i18n', 'data-i18n="dash.guide_title"')
@section('topbar_subtitle', 'I Wayan Sudarma • HPI-BLI-8941 • Ubud & Gianyar, Bali')

@section('sidebar_menu')
  <button type="button" class="al-sidebar-link active js-gd-nav" data-section="overview"><i class="bi bi-grid-1x2"></i><span data-i18n="dash.menu_overview">Dashboard</span></button>
  <button type="button" class="al-sidebar-link js-gd-nav" data-section="profile"><i class="bi bi-person-badge"></i><span data-i18n="dash.menu_profile">Profil Saya</span></button>
  <button type="button" class="al-sidebar-link js-gd-nav" data-section="availability"><i class="bi bi-calendar-week"></i><span data-i18n="dash.menu_availability">Ketersediaan Jadwal</span></button>
  <button type="button" class="al-sidebar-link js-gd-nav" data-section="bookings"><i class="bi bi-briefcase"></i><span data-i18n="dash.menu_bookings">Manajemen Booking</span></button>
  <button type="button" class="al-sidebar-link js-gd-nav" data-section="reviews"><i class="bi bi-star"></i><span data-i18n="dash.menu_reviews">Ulasan &amp; Rating</span></button>
  <button type="button" class="al-sidebar-link js-gd-nav" data-section="messages"><i class="bi bi-chat-dots"></i><span data-i18n="dash.menu_messages">Pesan</span></button>
  <button type="button" class="al-sidebar-link js-gd-nav" data-section="notifications"><i class="bi bi-bell"></i><span data-i18n="dash.menu_notifications">Notifikasi</span></button>
  <button type="button" class="al-sidebar-link js-gd-nav" data-section="settings"><i class="bi bi-gear"></i><span data-i18n="dash.menu_settings">Pengaturan Akun</span></button>
@endsection

@section('topbar_actions')
  <a href="{{ url('/guides/1') }}" class="btn btn-al-outline btn-sm d-none d-md-inline-flex"><i class="bi bi-box-arrow-up-right"></i> Profil Publik</a>
  <img src="{{ asset('images/guides/guide-wayan.jpg') }}" alt="I Wayan Sudarma" class="rounded-circle border border-al" style="width:36px;height:36px;object-fit:cover;">
@endsection

@section('content')
<!-- SECTION: OVERVIEW -->
<div id="gdSecOverview" class="js-gd-sec">
  <div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
      <div class="al-kpi-card">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="small text-al-muted">Total Booking</span>
          <div class="al-kpi-icon"><i class="bi bi-calendar-check"></i></div>
        </div>
        <div class="h3 mb-0 text-al-primary" id="gdKpiTotal">0</div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="al-kpi-card">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="small text-al-muted">Booking Mendatang</span>
          <div class="al-kpi-icon"><i class="bi bi-hourglass-split"></i></div>
        </div>
        <div class="h3 mb-0 text-al-primary" id="gdKpiUpcoming">0</div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="al-kpi-card">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="small text-al-muted">Booking Selesai</span>
          <div class="al-kpi-icon"><i class="bi bi-patch-check"></i></div>
        </div>
        <div class="h3 mb-0 text-al-primary" id="gdKpiCompleted">0</div>
      </div>
    </div>
    <div class="col-6 col-xl-3">
      <div class="al-kpi-card">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <span class="small text-al-muted">Rating Pemandu</span>
          <div class="al-kpi-icon"><i class="bi bi-star-fill text-al-accent"></i></div>
        </div>
        <div class="h3 mb-0 text-al-primary">4.98 <span class="fs-6 fw-normal text-al-muted">/ 5.0</span></div>
      </div>
    </div>
  </div>

  <div class="al-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0 text-al-primary">Aktivitas Booking Terbaru</h5>
      <button type="button" class="btn btn-al-cream btn-sm js-gd-jump" data-section="bookings">Kelola Semua</button>
    </div>
    <div class="table-responsive">
      <table class="table align-middle mb-0 small">
        <thead class="table-light">
          <tr><th>Kode</th><th>Wisatawan</th><th>Jadwal</th><th>Durasi</th><th>Total</th><th>Status</th></tr>
        </thead>
        <tbody id="gdRecentTable"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- SECTION: MY PROFILE -->
<div id="gdSecProfile" class="js-gd-sec d-none">
  <div class="al-card p-4">
    <h5 class="text-al-primary mb-1">Edit Profil &amp; Layanan Pemandu</h5>
    <p class="small text-al-muted mb-4">Perbarui informasi publik, tarif per jam, keahlian, dan wilayah layanan Anda (simulasi frontend).</p>
    <form id="gdProfileForm" class="row g-3">
      <div class="col-md-6">
        <label class="al-label">Nama Tampilan</label>
        <input type="text" id="gdProfName" class="al-input" value="I Wayan Sudarma" required>
      </div>
      <div class="col-md-6">
        <label class="al-label">Headline Keahlian</label>
        <input type="text" id="gdProfHeadline" class="al-input" value="Naturalis & Budayawan Lokal Ubud">
      </div>
      <div class="col-md-4">
        <label class="al-label">Wilayah Layanan</label>
        <input type="text" id="gdProfRegion" class="al-input" value="Ubud & Gianyar, Bali">
      </div>
      <div class="col-md-4">
        <label class="al-label">Tarif per Jam (IDR)</label>
        <input type="number" id="gdProfRate" class="al-input" value="250000" step="10000">
      </div>
      <div class="col-md-4">
        <label class="al-label">Pengalaman (Tahun)</label>
        <input type="number" id="gdProfExp" class="al-input" value="8">
      </div>
      <div class="col-md-6">
        <label class="al-label">Bahasa Dikuasai</label>
        <input type="text" id="gdProfLangs" class="al-input" value="Indonesian, Balinese, English, Japanese">
      </div>
      <div class="col-md-6">
        <label class="al-label">Keahlian / Aktivitas</label>
        <input type="text" id="gdProfSpecs" class="al-input" value="Ritual Melukat, Subak Agro-Forestry, Kuliner Desa">
      </div>
      <div class="col-12">
        <label class="al-label">Bio &amp; Overview</label>
        <textarea id="gdProfBio" rows="3" class="al-textarea">Lahir dan besar di jantung Gianyar, mendampingi wisatawan menikmati sisi otentik Bali melalui konservasi Subak, pura sakral, dan kuliner keluarga.</textarea>
      </div>
      <div class="col-12">
        <label class="al-label">Galeri Portofolio</label>
        <div class="row g-2">
          <div class="col-4 col-md-2"><img src="{{ asset('images/activities/melukat-ritual.jpg') }}" class="w-100 rounded-3" style="height:76px;object-fit:cover;" alt="Gallery 1"></div>
          <div class="col-4 col-md-2"><img src="{{ asset('images/activities/rice-terrace.jpg') }}" class="w-100 rounded-3" style="height:76px;object-fit:cover;" alt="Gallery 2"></div>
          <div class="col-4 col-md-2"><img src="{{ asset('images/destinations/ubud.jpg') }}" class="w-100 rounded-3" style="height:76px;object-fit:cover;" alt="Gallery 3"></div>
          <div class="col-4 col-md-2"><img src="{{ asset('images/activities/culinary-market.jpg') }}" class="w-100 rounded-3" style="height:76px;object-fit:cover;" alt="Gallery 4"></div>
        </div>
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-al-primary"><i class="bi bi-floppy"></i> Simpan Profil Pemandu</button>
      </div>
    </form>
  </div>
</div>

<!-- SECTION: AVAILABILITY -->
<div id="gdSecAvailability" class="js-gd-sec d-none">
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="al-card p-4">
        <h5 class="text-al-primary mb-3">Tambah Slot Jadwal</h5>
        <form id="gdAddAvailForm" class="d-flex flex-column gap-3">
          <div>
            <label class="al-label" for="gdAvDate">Tanggal</label>
            <input type="date" id="gdAvDate" class="al-input" value="2026-12-14" required>
          </div>
          <div class="row g-2">
            <div class="col-6">
              <label class="al-label" for="gdAvStart">Mulai</label>
              <input type="time" id="gdAvStart" class="al-input" value="08:00" required>
            </div>
            <div class="col-6">
              <label class="al-label" for="gdAvEnd">Selesai</label>
              <input type="time" id="gdAvEnd" class="al-input" value="16:00" required>
            </div>
          </div>
          <div>
            <label class="al-label" for="gdAvStatus">Status</label>
            <select id="gdAvStatus" class="al-select">
              <option value="available">Tersedia (Available)</option>
              <option value="unavailable">Tidak Tersedia (Unavailable)</option>
            </select>
          </div>
          <div>
            <label class="al-label" for="gdAvNote">Catatan Slot</label>
            <input type="text" id="gdAvNote" class="al-input" placeholder="Contoh: Slot Half Day Ubud">
          </div>
          <button type="submit" class="btn btn-al-primary w-100"><i class="bi bi-plus-lg"></i> Tambah Jadwal</button>
        </form>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="al-card p-4">
        <h5 class="text-al-primary mb-3">Kalender &amp; Daftar Ketersediaan</h5>
        <div class="table-responsive">
          <table class="table align-middle small mb-0">
            <thead class="table-light">
              <tr><th>Tanggal</th><th>Jam</th><th>Catatan</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody id="gdAvailTable"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SECTION: BOOKING MANAGEMENT -->
<div id="gdSecBookings" class="js-gd-sec d-none">
  <div class="al-card p-4">
    <h5 class="text-al-primary mb-1">Manajemen Permintaan Booking</h5>
    <p class="small text-al-muted mb-3">Terima atau tolak permintaan reservasi wisatawan secara langsung (simulasi tersinkron ke halaman Riwayat Booking).</p>
    <div class="table-responsive">
      <table class="table align-middle small mb-0">
        <thead class="table-light">
          <tr><th>Kode</th><th>Wisatawan</th><th>Jadwal &amp; Durasi</th><th>Total</th><th>Status</th><th class="text-end">Aksi</th></tr>
        </thead>
        <tbody id="gdBookingsTable"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- SECTION: REVIEWS -->
<div id="gdSecReviews" class="js-gd-sec d-none">
  <div class="al-card p-4">
    <h5 class="text-al-primary mb-3">Rating &amp; Ulasan Wisatawan</h5>
    <div id="gdReviewsWrap" class="d-flex flex-column gap-3"></div>
  </div>
</div>

<!-- SECTION: MESSAGES -->
<div id="gdSecMessages" class="js-gd-sec d-none">
  <div class="al-card p-4">
    <h5 class="text-al-primary mb-3">Pesan Masuk dari Wisatawan</h5>
    <div class="row g-3">
      <div class="col-md-4">
        <div class="list-group">
          <button type="button" class="list-group-item list-group-item-action active bg-al-primary border-0">
            <div class="fw-bold small">Raditya Pratama</div>
            <div style="font-size:11.5px;opacity:.85;">BOOK-ARH-81249 • Ubud</div>
          </button>
          <button type="button" class="list-group-item list-group-item-action" data-open-chat="1">
            <div class="fw-bold small">Sarah Mitchell</div>
            <div class="small text-al-muted">Tanya rute Subak</div>
          </button>
        </div>
      </div>
      <div class="col-md-8">
        <div id="gdChatBox" class="al-chat-messages mb-3"></div>
        <form id="gdChatForm" class="d-flex gap-2">
          <input type="text" id="gdChatInput" class="al-input" placeholder="Balas pesan wisatawan..." required>
          <button type="submit" class="btn btn-al-primary px-3"><i class="bi bi-send-fill"></i></button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- SECTION: NOTIFICATIONS -->
<div id="gdSecNotifications" class="js-gd-sec d-none">
  <div class="al-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0 text-al-primary">Notifikasi Pemandu</h5>
      <button type="button" id="gdMarkReadBtn" class="btn btn-al-cream btn-sm">Tandai Semua Dibaca</button>
    </div>
    <div id="gdNotifList" class="d-flex flex-column gap-2"></div>
  </div>
</div>

<!-- SECTION: SETTINGS -->
<div id="gdSecSettings" class="js-gd-sec d-none">
  <div class="al-card p-4">
    <h5 class="text-al-primary mb-3">Pengaturan Akun &amp; Pembayaran Pemandu</h5>
    <form id="gdSettingsForm" class="row g-3" style="max-width:640px;">
      <div class="col-12">
        <label class="al-label">Email Akun</label>
        <input type="email" class="al-input" value="wayan.ubud@arahlocal.id">
      </div>
      <div class="col-md-6">
        <label class="al-label">Bank Pencairan Honorarium (Simulasi)</label>
        <select class="al-select"><option>Bank BCA</option><option>Bank Mandiri</option><option>Bank BRI</option></select>
      </div>
      <div class="col-md-6">
        <label class="al-label">Nomor Rekening</label>
        <input type="text" class="al-input" value="****-****-8941">
      </div>
      <div class="col-12">
        <button type="submit" class="btn btn-al-primary">Simpan Pengaturan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/guide-dashboard.js') }}"></script>
@endpush
