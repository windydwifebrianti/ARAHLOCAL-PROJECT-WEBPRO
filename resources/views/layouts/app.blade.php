<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="al-user-name" content="{{ auth()->user()->name ?? '' }}">
  <meta name="al-auth" content="{{ auth()->check() ? '1' : '0' }}">
  <meta name="al-favorites" content="{{ auth()->check() ? \App\Models\Favorite::where('user_id', auth()->id())->pluck('guide_id')->toJson() : '[]' }}">
  <title>@yield('title', 'ARAHLOCAL — Temukan Pemandu Wisata Lokal Indonesia')</title>
  <link rel="icon" type="image/x-icon" href="{{ asset('logo/favicon.ico') }}">

  <!-- Google Fonts: Plus Jakarta Sans & DM Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 & Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <!-- ARAHLOCAL Design System -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
  @stack('styles')
</head>
<body>
  @include('components.navbar')

  <main>
    @if (session('status'))
      <div class="container pt-3">
        <div class="alert alert-info alert-dismissible fade show small mb-0" role="alert">
          {{ session('status') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      </div>
    @endif

    @yield('content')
  </main>

  @include('components.footer')
  @include('components.modals')

  <div id="alToastContainer" class="al-toast-container" aria-live="polite"></div>

  <!-- Scripts: jQuery, Bootstrap 5, ARAHLOCAL Core -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/language.js') }}"></script>
  <script src="{{ asset('js/mock-data.js') }}"></script>
 <script src="{{ asset('js/app.js') }}"></script>
 <script src="{{ asset('js/notification.js') }}"></script>
 <script src="{{ asset('js/support-ticket.js') }}"></script>

@stack('scripts')
</body>
</html>
