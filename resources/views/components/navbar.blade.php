<nav class="navbar navbar-expand-lg al-navbar">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand al-navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('logo/arahlocal-full.png') }}"
                 alt="ARAHLOCAL Logo"
                 class="d-none d-sm-block">

            <img src="{{ asset('logo/arahlocal-symbol.png') }}"
                 alt="ARAHLOCAL"
                 class="d-sm-none"
                 style="height:32px;">
        </a>

        <!-- Mobile Actions -->
        <div class="d-flex align-items-center gap-2 d-lg-none">
            <div class="al-lang-switcher" role="group" aria-label="Language switcher">
                <button type="button" class="al-lang-btn active" data-lang="id">ID</button>
                <button type="button" class="al-lang-btn" data-lang="en">EN</button>
            </div>

            <button class="navbar-toggler border-al"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#alMainNavbar"
                    aria-controls="alMainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="alMainNavbar">

            <!-- Navigation -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1 mt-3 mt-lg-0">

                <li class="nav-item">
                    <a class="nav-link al-nav-link {{ ($activeNav ?? '') === 'home' ? 'active' : '' }}"
                       href="{{ route('home') }}"
                       data-i18n="nav.home">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link al-nav-link {{ ($activeNav ?? '') === 'guides' ? 'active' : '' }}"
                       href="{{ url('/guides') }}"
                       data-i18n="nav.find_guide">
                        Cari Pemandu
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link al-nav-link {{ ($activeNav ?? '') === 'about' ? 'active' : '' }}"
                       href="{{ route('about') }}"
                       data-i18n="nav.about">
                        Tentang Kami
                    </a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link al-nav-link {{ ($activeNav ?? '') === 'bookings' ? 'active' : '' }}"
                           href="{{ url('/bookings') }}"
                           data-i18n="nav.bookings">
                            Riwayat Booking
                        </a>
                    </li>
                @endauth

                @guest
                    <li class="nav-item">
                        <a class="nav-link al-nav-link"
                           href="{{ url('/guides') }}">
                            Jelajahi Pemandu
                        </a>
                    </li>
                @endguest

            </ul>

            <!-- Right Actions -->
            <div class="d-flex flex-wrap flex-lg-nowrap align-items-center gap-2 mt-2 mt-lg-0">

                <!-- Language Switcher -->
                <div class="al-lang-switcher d-none d-lg-inline-flex flex-shrink-0"
                     role="group"
                     aria-label="Language switcher">
                    <button type="button" class="al-lang-btn active" data-lang="id">ID</button>
                    <button type="button" class="al-lang-btn" data-lang="en">EN</button>
                </div>

                @guest
                    <!-- Guest Menu -->
                    <a href="{{ route('login') }}"
                       class="btn btn-al-outline btn-sm px-3 text-nowrap"
                       data-i18n="nav.sign_in">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn btn-al-primary btn-sm px-3 text-nowrap"
                       data-i18n="nav.sign_up">
                        Daftar
                    </a>
                @endguest

                @auth
                    <!-- Authenticated User Menu -->
                    <div class="dropdown">
                        <button class="btn p-1 pe-3 rounded-pill border border-al bg-white d-flex align-items-center gap-2"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">

                            <span class="rounded-circle bg-al-primary text-white d-inline-flex align-items-center justify-content-center"
                                  style="width:34px;height:34px;">
                                <i class="bi bi-person-fill"></i>
                            </span>

                            <span class="small fw-semibold text-dark">
                                {{ auth()->user()->name }}
                            </span>

                            <i class="bi bi-chevron-down small"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end border-al shadow-sm rounded-3">

                            <li>
                                <a class="dropdown-item py-2"
                                   href="{{ route('profile') }}">
                                    <i class="bi bi-person-circle me-2 text-al-primary"></i>
                                    Profil Saya
                                </a>
                            </li>

                            @if(auth()->user()->role === 'guide')
                                <li>
                                    <a class="dropdown-item py-2"
                                       href="{{ route('guide.dashboard') }}">
                                        <i class="bi bi-compass me-2 text-al-primary"></i>
                                        Dashboard Pemandu
                                    </a>
                                </li>
                            @endif

                            @if(auth()->user()->role === 'admin')
                                <li>
                                    <a class="dropdown-item py-2"
                                       href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-shield-check me-2 text-al-primary"></i>
                                        Dashboard Admin
                                    </a>
                                </li>
                            @endif

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Keluar
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </div>
                @endauth

            </div>
        </div>
    </div>
</nav>