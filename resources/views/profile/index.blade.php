@extends('layouts.app')

@section('title', 'Profil Saya — ARAHLOCAL')

@section('content')
<section class="py-4 py-lg-5 bg-al-cream-soft">
  <div class="container">
    <!-- Profile Header Card (Sesuai Proposal hal. 27 & 35) -->
    <div class="al-card p-4 mb-4" style="background:linear-gradient(135deg, #F2F7F3 0%, #FAF8EF 100%);">
      <div class="row align-items-center g-3">
        <div class="col-lg-8">
          <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
            <div class="position-relative">
              <img id="upAvatarImg" src="{{ asset('images/avatars/traveler-raditya.jpg') }}" alt="Avatar" class="rounded-4 border border-2 border-white shadow-sm" style="width:86px;height:86px;object-fit:cover;">
              <span class="position-absolute bottom-0 end-0 bg-al-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width:26px;height:26px;" title="Terverifikasi">
                <i class="bi bi-check-lg small"></i>
              </span>
            </div>
            <div>
              <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <h1 id="upDisplayName" class="h3 mb-0 text-al-primary">Raditya Pratama</h1>
                <span class="al-badge al-badge-verified">Traveler</span>
                <span class="al-badge al-badge-cream"><i class="bi bi-patch-check-fill text-al-primary"></i>Identitas Terverifikasi</span>
              </div>
              <div class="d-flex flex-wrap gap-3 small text-al-muted">
                <span><i class="bi bi-envelope me-1"></i><span id="upDisplayEmail">raditya.pratama@email.com</span></span>
                <span><i class="bi bi-telephone me-1"></i><span id="upDisplayPhone">+62 812-3456-7890</span></span>
                <span><i class="bi bi-calendar3 me-1"></i><span data-i18n="user.member_since">Member sejak</span> <span id="upMemberSince">Maret 2024</span></span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 text-lg-end">
          <button type="button" id="upQuickEditBtn" class="btn btn-al-primary btn-sm px-3">
            <i class="bi bi-pencil-square"></i> <span data-i18n="user.edit_profile">Edit Profil</span>
          </button>
        </div>
      </div>

      <!-- 4 Mini Stat Cards (Sesuai Proposal hal. 35) -->
      <div class="row g-3 mt-3 pt-3 border-top border-al">
        <div class="col-6 col-md-3">
          <div class="bg-white rounded-3 p-3 border border-al">
            <div class="small text-al-muted" data-i18n="user.stat_total">Total Booking</div>
            <div class="h4 mb-0 text-al-primary" id="upStatTotal">0</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="bg-white rounded-3 p-3 border border-al">
            <div class="small text-al-muted" data-i18n="user.stat_upcoming">Perjalanan Mendatang</div>
            <div class="h4 mb-0 text-al-primary" id="upStatUpcoming">0</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="bg-white rounded-3 p-3 border border-al">
            <div class="small text-al-muted" data-i18n="user.stat_completed">Perjalanan Selesai</div>
            <div class="h4 mb-0 text-al-primary" id="upStatCompleted">0</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="bg-white rounded-3 p-3 border border-al">
            <div class="small text-al-muted" data-i18n="user.stat_favorites">Guide Favorit</div>
            <div class="h4 mb-0 text-al-primary" id="upStatFavs">0</div>
          </div>
        </div>
      </div>
    </div>

    <!-- 3 Tabs Container (Sesuai Proposal hal. 27-28) -->
    <div class="al-tabs mb-4" role="tablist">
      <button type="button" class="al-tab-btn active js-profile-tab" data-tab="personal">
        <i class="bi bi-person-lines-fill"></i> <span data-i18n="user.tab_personal">Informasi Pribadi</span>
      </button>
      <button type="button" class="al-tab-btn js-profile-tab" data-tab="bookings">
        <i class="bi bi-bag-check"></i> <span data-i18n="user.tab_bookings">Riwayat Pemesanan</span>
        <span class="badge bg-al-primary rounded-pill" id="upTabBookingBadge">4</span>
      </button>
      <button type="button" class="al-tab-btn js-profile-tab" data-tab="security">
        <i class="bi bi-sliders"></i> <span data-i18n="user.tab_security">Pengaturan Akun &amp; Keamanan</span>
      </button>
    </div>

    <!-- TAB 1: INFORMASI PRIBADI -->
    <div id="upPanePersonal" class="al-card p-4 js-profile-pane">
      <h2 class="h5 text-al-primary mb-1" data-i18n="user.personal_title">Informasi Pribadi</h2>
      <p class="small text-al-muted mb-4" data-i18n="user.personal_desc">Kelola rincian identitas Anda agar pemandu lokal dapat mengenali Anda dengan nyaman.</p>

      <form id="upPersonalForm">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="al-label" for="upInputName" data-i18n="auth.full_name">Nama Lengkap</label>
            <input type="text" id="upInputName" class="al-input" required>
          </div>
          <div class="col-md-6">
            <label class="al-label" for="upInputEmail" data-i18n="auth.email">Alamat Email</label>
            <input type="email" id="upInputEmail" class="al-input" required>
          </div>
          <div class="col-md-6">
            <label class="al-label" for="upInputPhone" data-i18n="user.phone">Nomor Telepon / WhatsApp</label>
            <input type="text" id="upInputPhone" class="al-input">
          </div>
          <div class="col-md-6">
            <label class="al-label" for="upInputBirth" data-i18n="user.birth_date">Tanggal Lahir</label>
            <input type="date" id="upInputBirth" class="al-input">
          </div>
          <div class="col-md-6">
            <label class="al-label" for="upInputCity" data-i18n="user.city">Kota Asal / Domisili</label>
            <input type="text" id="upInputCity" class="al-input">
          </div>
          <div class="col-md-6">
            <label class="al-label" data-i18n="user.languages">Bahasa yang Dikuasai</label>
            <div class="d-flex flex-wrap align-items-center gap-2 p-2 rounded-3 bg-al-cream-soft border border-al">
              <div id="upLangTags" class="d-flex flex-wrap gap-1"></div>
              <div class="input-group input-group-sm" style="width:170px;">
                <input type="text" id="upNewLangInput" class="form-control" placeholder="Tambah bahasa...">
                <button type="button" id="upAddLangBtn" class="btn btn-al-primary">+</button>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="d-flex justify-content-between">
              <label class="al-label" for="upInputBio" data-i18n="user.bio">Bio Singkat Traveler</label>
              <span class="small text-al-muted"><span id="upBioCount">0</span> / 200 karakter</span>
            </div>
            <textarea id="upInputBio" rows="3" maxlength="200" class="al-textarea"></textarea>
          </div>
        </div>

        <div class="d-flex gap-2 mt-4">
          <button type="submit" class="btn btn-al-primary">
            <i class="bi bi-floppy"></i> <span data-i18n="common.save">Simpan Perubahan</span>
          </button>
          <button type="button" id="upCancelPersonalBtn" class="btn btn-al-cream" data-i18n="common.cancel">Batal</button>
        </div>
      </form>
    </div>

    <!-- TAB 2: RIWAYAT PEMESANAN -->
    <div id="upPaneBookings" class="al-card p-4 js-profile-pane d-none">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
          <h2 class="h5 text-al-primary mb-1" data-i18n="user.tab_bookings">Riwayat &amp; Jadwal Perjalanan</h2>
          <p class="small text-al-muted mb-0">Lacak status ekspedisi aktif dan petualangan yang telah Anda lewati bersama pemandu lokal ARAHLOCAL.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
          <select id="upBookingFilter" class="al-select py-2" style="width:auto;">
            <option value="all">Semua Status</option>
            <option value="confirmed">Dikonfirmasi</option>
            <option value="pending">Menunggu</option>
            <option value="completed">Selesai</option>
            <option value="cancelled">Dibatalkan</option>
          </select>
          <a href="{{ url('/bookings') }}" class="btn btn-al-outline btn-sm">Halaman Penuh</a>
        </div>
      </div>
      <div id="upBookingsList" class="d-flex flex-column gap-3"></div>
    </div>

    <!-- TAB 3: PENGATURAN AKUN & KEAMANAN (Sesuai Proposal hal. 28 & 36) -->
    <div id="upPaneSecurity" class="al-card p-4 js-profile-pane d-none">
      <h2 class="h5 text-al-primary mb-1" data-i18n="user.security_title">Pengaturan Akun &amp; Keamanan</h2>
      <p class="small text-al-muted mb-4" data-i18n="user.security_desc">Konfigurasikan keamanan kata sandi, preferensi bahasa antarmuka, dan pengaturan akun Anda.</p>

      <!-- Ubah Kata Sandi -->
      <div class="p-4 rounded-4 bg-al-cream-soft border border-al mb-4">
        <h6 class="fw-bold text-al-primary mb-1"><i class="bi bi-shield-lock me-2"></i><span data-i18n="user.change_pw_title">Ubah Kata Sandi</span></h6>
        <p class="small text-al-muted mb-3">Pastikan kata sandi baru Anda minimal memiliki 8 karakter dengan kombinasi huruf dan angka.</p>
        <form id="upPasswordForm" class="row g-3">
          <div class="col-md-4">
            <label class="al-label" for="upCurPw" data-i18n="user.current_pw">Kata Sandi Saat Ini</label>
            <input type="password" id="upCurPw" class="al-input" placeholder="••••••••" required>
          </div>
          <div class="col-md-4">
            <label class="al-label" for="upNewPw" data-i18n="user.new_pw">Kata Sandi Baru</label>
            <input type="password" id="upNewPw" class="al-input" placeholder="Minimal 8 karakter" required>
          </div>
          <div class="col-md-4">
            <label class="al-label" for="upConfirmPw" data-i18n="auth.confirm_password">Konfirmasi Kata Sandi</label>
            <input type="password" id="upConfirmPw" class="al-input" placeholder="Ulangi kata sandi baru" required>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-al-primary btn-sm px-4" data-i18n="user.update_pw_btn">Perbarui Kata Sandi</button>
          </div>
        </form>
      </div>

      <!-- Pengaturan Bahasa -->
      <div class="p-4 rounded-4 bg-white border border-al mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          <h6 class="fw-bold text-al-primary mb-1" data-i18n="user.lang_pref_title">Preferensi Bahasa Antarmuka</h6>
          <div class="small text-al-muted">Pilih bahasa utama yang digunakan di seluruh halaman ARAHLOCAL.</div>
        </div>
        <div class="al-lang-switcher">
          <button type="button" class="al-lang-btn active" data-lang="id">Bahasa Indonesia (ID)</button>
          <button type="button" class="al-lang-btn" data-lang="en">English (EN)</button>
        </div>
      </div>

      <!-- Zona Bahaya Akun (Sesuai Proposal hal. 36) -->
      <div class="p-4 rounded-4 border" style="background:var(--al-danger-soft);border-color:#F2C5C5!important;">
        <h6 class="fw-bold text-danger mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i><span data-i18n="user.danger_zone">Zona Bahaya Akun</span></h6>
        <p class="small text-al-muted mb-3" data-i18n="user.danger_desc">Tindakan autentikasi dan penutupan akun permanen (simulasi frontend).</p>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 rounded-3 bg-white border border-al mb-3">
          <div>
            <div class="fw-bold small" data-i18n="user.logout_session">Keluar dari Sesi Ini</div>
            <div class="small text-al-muted">Akhiri sesi aktif Anda pada perangkat browser ini.</div>
          </div>
          <a href="{{ url('/login') }}" class="btn btn-al-outline btn-sm text-danger border-danger"><i class="bi bi-box-arrow-right me-1"></i><span data-i18n="nav.logout">Keluar Akun</span></a>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 rounded-3 bg-white border border-danger">
          <div>
            <div class="fw-bold small text-danger" data-i18n="user.delete_account">Hapus Akun ARAHLOCAL</div>
            <div class="small text-al-muted">Menghapus data profil dan riwayat simulasi lokal secara permanen.</div>
          </div>
          <button type="button" class="btn btn-al-danger btn-sm" data-bs-toggle="modal" data-bs-target="#upDeleteAccModal"><i class="bi bi-trash me-1"></i>Hapus Akun</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Modal Konfirmasi Hapus Akun (Sesuai Proposal hal. 36) -->
<div class="modal fade" id="upDeleteAccModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header bg-danger text-white">
        <h6 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Konfirmasi Hapus Akun</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="upDeleteAccForm">
        <div class="modal-body p-4">
          <p class="small text-al-muted">Peringatan: Tindakan ini akan mereset data simulasi akun lokal Anda. Masukkan kata sandi untuk mengonfirmasi penghapusan:</p>
          <input type="password" id="upDeletePwInput" class="al-input" placeholder="Masukkan kata sandi Anda..." required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-al-cream btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-al-danger btn-sm">Ya, Hapus Akun (Simulasi)</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/profile.js') }}"></script>
@endpush
