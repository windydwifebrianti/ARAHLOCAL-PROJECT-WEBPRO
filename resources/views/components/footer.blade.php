<footer class="al-footer mt-auto">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom"
            style="border-color:rgba(255,255,255,.15)!important;">

            <!-- INFORMASI ARAHLOCAL -->
            <div class="col-lg-4">
                <div class="al-footer-logo-box mb-3">
                    <img
                        src="{{ asset('logo/arahlocal-full.png') }}"
                        alt="ARAHLOCAL"
                        style="height:30px;width:auto;"
                    >
                </div>

                <p class="small mb-3"
                    style="max-width:340px;"
                    data-i18n="footer.tagline">
                    Platform marketplace pemandu wisata lokal di Indonesia.
                    Jelajahi Nusantara dengan lebih dekat, aman, dan bermakna.
                </p>

                <div class="d-flex gap-2">
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-light rounded-pill px-3"
                        data-bs-toggle="modal"
                        data-bs-target="#alSupportModal"
                    >
                        <i class="bi bi-headset me-1"></i>
                        <span data-i18n="nav.support">
                            Pusat Bantuan
                        </span>
                    </button>
                </div>
            </div>

            <!-- JELAJAHI -->
            <div class="col-6 col-lg-2">
                <h6 data-i18n="footer.explore">Jelajahi</h6>

                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li>
                        <a href="{{ url('/') }}" data-i18n="nav.home">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/guides') }}"
                            data-i18n="nav.find_guide">
                            Cari Pemandu
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/guides?dest=Bali') }}">
                            Bali &amp; Ubud
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/guides?dest=Yogyakarta') }}">
                            Yogyakarta
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/guides?dest=Labuan Bajo') }}">
                            Labuan Bajo
                        </a>
                    </li>
                </ul>
            </div>

            <!-- PERUSAHAAN DAN BANTUAN -->
            <div class="col-6 col-lg-3">
                <h6 data-i18n="footer.company">
                    Perusahaan &amp; Bantuan
                </h6>

                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li>
                        <a href="{{ url('/about') }}" data-i18n="nav.about">
                            Tentang Kami
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/bookings') }}"
                            data-i18n="nav.bookings">
                            Riwayat Booking
                        </a>
                    </li>

                    <li>
                        <a
                            href="#"
                            data-bs-toggle="modal"
                            data-bs-target="#alSupportModal"
                            data-i18n="nav.support"
                        >
                            Pusat Bantuan &amp; Pelaporan
                        </a>
                    </li>
                </ul>
            </div>

            <!-- AKUN TRAVELER -->
            <div class="col-lg-3">
                <h6>Akun Traveler</h6>

                <ul class="list-unstyled d-flex flex-column gap-2 small">

                    @auth
                        <li>
                            <a href="{{ route('profile') }}">
                                <i class="bi bi-person me-1"></i>
                                Profil Traveler
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('bookings.index') }}">
                                <i class="bi bi-calendar-check me-1"></i>
                                Riwayat Booking
                            </a>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                Masuk
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-1"></i>
                                Daftar Traveler
                            </a>
                        </li>
                    @endauth

                </ul>
            </div>

        </div>

        <!-- COPYRIGHT -->
        <div
            class="d-flex flex-column flex-md-row justify-content-between
            align-items-center pt-4 gap-2 small"
            style="opacity:.82;"
        >
            <div data-i18n="footer.rights">
                © 2026 ARAHLOCAL — Tugas Besar Pemrograman Web Kelompok 7
                (Telkom University)
            </div>
        </div>
    </div>
</footer>