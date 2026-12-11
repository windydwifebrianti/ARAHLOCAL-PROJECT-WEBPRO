
<nav class="navbar navbar-expand-lg al-navbar">

    <div class="container">

        <!-- Logo -->
        <a
            class="navbar-brand al-navbar-brand d-flex align-items-center"
            href="{{ route('home') }}"
        >

            <img
                src="{{ asset('logo/arahlocal-full.png') }}"
                alt="ARAHLOCAL Logo"
                class="d-none d-sm-block"
            >

            <img
                src="{{ asset('logo/arahlocal-symbol.png') }}"
                alt="ARAHLOCAL"
                class="d-sm-none"
                style="height:32px;"
            >

        </a>

        <!-- Mobile Actions -->
        <div class="d-flex align-items-center gap-2 d-lg-none">

            <div
                class="al-lang-switcher"
                role="group"
                aria-label="Language switcher"
            >

                <button
                    type="button"
                    class="al-lang-btn active"
                    data-lang="id"
                >
                    ID
                </button>

                <button
                    type="button"
                    class="al-lang-btn"
                    data-lang="en"
                >
                    EN
                </button>

            </div>

            <button
                class="navbar-toggler border-al"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#alMainNavbar"
                aria-controls="alMainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >

                <span class="navbar-toggler-icon"></span>

            </button>

        </div>

        <!-- Navbar Content -->
        <div
            class="collapse navbar-collapse"
            id="alMainNavbar"
        >

            <!-- Main Navigation -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1 mt-3 mt-lg-0">

                <li class="nav-item">

                    <a
                        class="nav-link al-nav-link {{ ($activeNav ?? '') === 'home' ? 'active' : '' }}"
                        href="{{ route('home') }}"
                    >
                        Beranda
                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link al-nav-link {{ ($activeNav ?? '') === 'guides' ? 'active' : '' }}"
                        href="{{ route('guides.index') }}"
                    >
                        Cari Pemandu
                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link al-nav-link {{ ($activeNav ?? '') === 'about' ? 'active' : '' }}"
                        href="{{ route('about') }}"
                    >
                        Tentang Kami
                    </a>

                </li>

                @auth

                    <li class="nav-item">

                        <a
                            class="nav-link al-nav-link"
                            href="{{ route('bookings.index') }}"
                        >
                            Riwayat Booking
                        </a>

                    </li>

                @endauth

            </ul>

            <!-- Right Actions -->
            <div class="d-flex flex-wrap flex-lg-nowrap align-items-center gap-2 mt-2 mt-lg-0">

                <!-- Desktop Language Switcher -->
                <div
                    class="al-lang-switcher d-none d-lg-inline-flex flex-shrink-0"
                    role="group"
                    aria-label="Language switcher"
                >

                    <button
                        type="button"
                        class="al-lang-btn active"
                        data-lang="id"
                    >
                        ID
                    </button>

                    <button
                        type="button"
                        class="al-lang-btn"
                        data-lang="en"
                    >
                        EN
                    </button>

                </div>

                @auth

                    <!-- Notification Placeholder -->
                    <div class="dropdown flex-shrink-0">

                        <button
                            class="al-icon-btn"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Notifications"
                        >

                            <i class="bi bi-bell"></i>

                            <span
                                id="alServerNotifDot"
                                class="al-notif-dot"
                            ></span>

                        </button>

                        <div
                            class="dropdown-menu dropdown-menu-end border-al shadow-md rounded-4 p-0 overflow-hidden"
                            style="width:320px;"
                        >

                            <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-al-cream border-bottom border-al">

                                <span class="fw-bold small text-al-primary">

                                    Notifikasi
                                    (<span id="alServerNotifCount">0</span>)

                                </span>

                                <a
                                    href="#"
                                    id="alMarkServerNotifReadBtn"
                                    class="small text-al-secondary"
                                >
                                    Tandai semua dibaca
                                </a>

                            </div>

                            <div
                                id="alServerNotifList"
                                style="max-height:280px;overflow-y:auto;"
                            ></div>

                        </div>

                    </div>

                    <!-- Profile -->
                    <a
                        href="{{ route('profile') }}"
                        class="d-inline-flex align-items-center gap-2 p-1 pe-xxl-2 rounded-pill border border-al bg-white flex-shrink-0"
                        title="Profil Saya"
                    >

                        <img
                            id="alNavUserAvatar"
                            src="{{ asset('images/avatars/traveler-raditya.jpg') }}"
                            alt="User"
                            class="rounded-circle"
                            style="width:30px;height:30px;object-fit:cover;"
                        >

                        <span
                            id="alNavUserName"
                            class="small fw-semibold text-dark d-none d-xxl-inline text-nowrap"
                        >
                            {{ Auth::user()->name }}
                        </span>

                    </a>

                    <!-- Logout -->
                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                        class="d-inline"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-al-outline btn-sm px-3 text-nowrap"
                        >
                            <i class="bi bi-box-arrow-right"></i>
                            Keluar
                        </button>

                    </form>

                @endauth

                @guest

                    <!-- Guest Buttons -->
                    <a
                        href="{{ route('login') }}"
                        class="btn btn-al-outline btn-sm px-3 text-nowrap"
                    >
                        Masuk
                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="btn btn-al-primary btn-sm px-3 text-nowrap"
                    >
                        Daftar
                    </a>

                @endguest

            </div>

        </div>

    </div>

</nav>
