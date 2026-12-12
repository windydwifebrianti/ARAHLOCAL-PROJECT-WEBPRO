<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'ARAHLOCAL — Dashboard')</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('logo/favicon.ico') }}">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
  @stack('styles')
</head>
<body>
  <div class="al-dashboard-wrap">
    <!-- Sidebar Backdrop (Mobile) -->
    <div id="alSidebarBackdrop" class="al-sidebar-backdrop"></div>

    <!-- Sidebar -->
    <aside id="alDashboardSidebar" class="al-sidebar">
      <div class="al-sidebar-brand">
        <a href="{{ url('/') }}" class="d-inline-flex align-items-center gap-2 text-white">
          <span class="bg-white rounded-3 px-2 py-1 d-inline-flex align-items-center">
            <img src="{{ asset('logo/arahlocal-full.png') }}" alt="ARAHLOCAL" style="height:26px;width:auto;">
          </span>
        </a>
        <span class="badge bg-light text-al-primary small">@yield('role_badge', 'Portal')</span>
      </div>
      <nav class="al-sidebar-nav">
        @yield('sidebar_menu')
      </nav>
      <div class="p-3 border-top" style="border-color:rgba(255,255,255,.14)!important;">
        <a href="{{ url('/') }}" class="al-sidebar-link mb-1">
          <i class="bi bi-globe2"></i>
          <span data-i18n="nav.back_home">Kembali ke Beranda</span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
          @csrf
          <button type="submit" class="al-sidebar-link text-warning w-100 border-0 bg-transparent text-start">
            <i class="bi bi-box-arrow-right"></i>
            <span data-i18n="nav.logout">Keluar</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Dashboard Area -->
    <div class="al-dashboard-main">
      <header class="al-dashboard-topbar">
        <div class="d-flex align-items-center gap-3">
          <button type="button" id="alSidebarToggle" class="btn btn-al-cream btn-sm d-lg-none" aria-label="Toggle sidebar">
            <i class="bi bi-list fs-5"></i>
          </button>
          <div>
            <h1 class="h5 mb-0 text-al-primary" @yield('topbar_title_i18n')>@yield('topbar_title', 'Dashboard')</h1>
            <div class="small text-al-muted d-none d-sm-block">@yield('topbar_subtitle', 'Simulasi Frontend ARAHLOCAL')</div>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2">
          <div class="al-lang-switcher" role="group" aria-label="Language switcher">
            <button type="button" class="al-lang-btn active" data-lang="id">ID</button>
            <button type="button" class="al-lang-btn" data-lang="en">EN</button>
          </div>
          @yield('topbar_actions')
        </div>
      </header>

      <main class="p-3 p-md-4 flex-grow-1">
        @yield('content')
      </main>
    </div>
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
