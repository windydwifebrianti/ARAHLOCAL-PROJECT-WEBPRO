<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'ARAHLOCAL — Autentikasi')</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('logo/favicon.ico') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>
  <div class="al-auth-shell">
    <!-- Top Slim Header (Sesuai Proposal hal. 22-23) -->
    <header class="bg-white border-bottom border-al py-3">
      <div class="container d-flex align-items-center justify-content-between gap-2">
        <a href="{{ url('/') }}" class="small fw-semibold text-al-muted d-inline-flex align-items-center gap-1">
          <i class="bi bi-arrow-left"></i>
          <span data-i18n="nav.back_home">Kembali ke Beranda</span>
        </a>
        <a href="{{ url('/') }}" class="al-navbar-brand">
          <img src="{{ asset('logo/arahlocal-full.png') }}" alt="ARAHLOCAL">
        </a>
        <div class="d-flex align-items-center gap-2">
          <div class="al-lang-switcher" role="group" aria-label="Language switcher">
            <button type="button" class="al-lang-btn active" data-lang="id">ID</button>
            <button type="button" class="al-lang-btn" data-lang="en">EN</button>
          </div>
          <button type="button" class="btn btn-sm btn-al-cream d-none d-sm-inline-flex" data-bs-toggle="modal" data-bs-target="#alSupportModal">
            <i class="bi bi-question-circle"></i>
            <span data-i18n="nav.support">Pusat Bantuan</span>
          </button>
        </div>
      </div>
    </header>

    <main class="flex-grow-1 d-flex align-items-center justify-content-center py-5 px-3">
      @yield('content')
    </main>

    <footer class="py-3 text-center small text-al-muted">
      <span data-i18n="common.simulation_note">Simulasi Frontend — Data tersimpan sementara di browser (localStorage), belum terhubung ke database atau layanan eksternal.</span>
    </footer>
  </div>

  @include('components.modals')
  <div id="alToastContainer" class="al-toast-container" aria-live="polite"></div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/language.js') }}"></script>
  <script src="{{ asset('js/mock-data.js') }}"></script>
  <script src="{{ asset('js/app.js') }}"></script>
  @stack('scripts')
</body>
</html>
