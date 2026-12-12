<footer class="al-footer mt-auto">
  <div class="container">
    <div class="row g-4 pb-4 border-bottom" style="border-color:rgba(255,255,255,.15)!important;">
      <div class="col-lg-4">
        <div class="al-footer-logo-box mb-3">
          <img src="{{ asset('logo/arahlocal-full.png') }}" alt="ARAHLOCAL" style="height:30px;width:auto;">
        </div>
        <p class="small mb-3" style="max-width:340px;" data-i18n="footer.tagline">
          Platform marketplace pemandu wisata lokal terverifikasi di Indonesia. Jelajahi Nusantara dengan lebih dekat, aman, dan bermakna.
        </p>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#alSupportModal">
            <i class="bi bi-headset me-1"></i>
            <span data-i18n="nav.support">Pusat Bantuan</span>
          </button>
        </div>
      </div>

      <div class="col-6 col-lg-2">
        <h6 data-i18n="footer.explore">Jelajahi</h6>
        <ul class="list-unstyled d-flex flex-column gap-2 small">
          <li><a href="{{ url('/') }}" data-i18n="nav.home">Beranda</a></li>
          <li><a href="{{ url('/guides') }}" data-i18n="nav.find_guide">Cari Pemandu</a></li>
          <li><a href="{{ url('/guides?dest=Bali') }}">Bali &amp; Ubud</a></li>
          <li><a href="{{ url('/guides?dest=Yogyakarta') }}">Yogyakarta</a></li>
          <li><a href="{{ url('/guides?dest=Labuan Bajo') }}">Labuan Bajo</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-3">
        <h6 data-i18n="footer.company">Perusahaan &amp; Bantuan</h6>
        <ul class="list-unstyled d-flex flex-column gap-2 small">
          <li><a href="{{ url('/about') }}" data-i18n="nav.about">Tentang Kami</a></li>
          <li><a href="{{ url('/register?role=guide') }}" data-i18n="home.cta_guide_btn">Daftar Sebagai Pemandu</a></li>
          <li><a href="{{ url('/bookings') }}" data-i18n="nav.bookings">Riwayat Booking</a></li>
          <li><a href="#" data-bs-toggle="modal" data-bs-target="#alSupportModal" data-i18n="nav.support">Pusat Bantuan &amp; Pelaporan</a></li>
        </ul>
      </div>

      <div class="col-lg-3">
        <h6 data-i18n="footer.portals">Akses Cepat &amp; Demo</h6>
        <ul class="list-unstyled d-flex flex-column gap-2 small">
          @auth
            <li><a href="{{ url('/profile') }}"><i class="bi bi-person me-1"></i><span data-i18n="nav.profile">Profil Traveler</span></a></li>
            @if (auth()->user()->role === 'guide')
              <li><a href="{{ url('/guide/dashboard') }}"><i class="bi bi-compass me-1"></i><span data-i18n="nav.guide_dash">Dashboard Pemandu</span></a></li>
            @endif
            @if (auth()->user()->role === 'admin')
              <li><a href="{{ url('/admin/dashboard') }}"><i class="bi bi-shield-check me-1"></i><span data-i18n="nav.admin_dash">Dashboard Admin</span></a></li>
            @endif
          @else
            <li><a href="{{ url('/login') }}"><i class="bi bi-box-arrow-in-right me-1"></i><span data-i18n="nav.sign_in">Masuk / Daftar</span></a></li>
          @endauth
        </ul>
      </div>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-4 gap-2 small" style="opacity:.82;">
      <div data-i18n="footer.rights">© 2026 ARAHLOCAL — Tugas Besar Pemrograman Web Kelompok 7 (Telkom University)</div>
    </div>
  </div>
</footer>
