@extends('layouts.app')

@section('title', 'Profil Saya — ARAHLOCAL')

@section('content')
@php
    $user = auth()->user();
@endphp

<section class="py-4 py-lg-5 bg-al-cream-soft">
    <div class="container">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- PROFILE HEADER -->
        <div class="al-card p-4 mb-4"
             style="background:linear-gradient(135deg, #F2F7F3 0%, #FAF8EF 100%);">

            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-4 bg-al-primary text-white d-flex align-items-center justify-content-center"
                             style="width:86px;height:86px;font-size:32px;">
                            <i class="bi bi-person-fill"></i>
                        </div>

                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h1 class="h3 mb-0 text-al-primary">
                                    {{ $user->name }}
                                </h1>

                                <span class="al-badge al-badge-verified">
                                    {{ ucfirst($user->role) }}
                                </span>

                                @if($user->account_status === 'active')
                                    <span class="al-badge al-badge-cream">
                                        <i class="bi bi-check-circle-fill text-al-primary"></i>
                                        Akun Aktif
                                    </span>
                                @endif
                            </div>

                            <div class="d-flex flex-wrap gap-3 small text-al-muted">
                                <span>
                                    <i class="bi bi-envelope me-1"></i>
                                    {{ $user->email }}
                                </span>

                                @if($user->phone)
                                    <span>
                                        <i class="bi bi-telephone me-1"></i>
                                        {{ $user->phone }}
                                    </span>
                                @endif

                                <span>
                                    <i class="bi bi-calendar3 me-1"></i>
                                    Bergabung {{ $user->created_at->translatedFormat('F Y') }}
                                </span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <button type="button"
                            id="upQuickEditBtn"
                            class="btn btn-al-primary btn-sm px-3">
                        <i class="bi bi-pencil-square"></i>
                        Edit Profil
                    </button>
                </div>
            </div>
        </div>

        <!-- TABS -->
        <div class="al-tabs mb-4" role="tablist">
            <button type="button"
                    class="al-tab-btn active js-profile-tab"
                    data-tab="personal">
                <i class="bi bi-person-lines-fill"></i>
                Informasi Pribadi
            </button>

            <button type="button"
                    class="al-tab-btn js-profile-tab"
                    data-tab="bookings">
                <i class="bi bi-bag-check"></i>
                Riwayat Pemesanan
            </button>

            <button type="button"
                    class="al-tab-btn js-profile-tab"
                    data-tab="security">
                <i class="bi bi-sliders"></i>
                Pengaturan Akun
            </button>
        </div>

        <!-- TAB PERSONAL -->
        <div id="upPanePersonal" class="al-card p-4 js-profile-pane">

            <h2 class="h5 text-al-primary mb-1">
                Informasi Pribadi
            </h2>

            <p class="small text-al-muted mb-4">
                Kelola informasi akun ARAHLOCAL kamu.
            </p>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="al-label" for="upInputName">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               id="upInputName"
                               name="name"
                               class="al-input"
                               value="{{ old('name', $user->name) }}"
                               maxlength="120"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="al-label" for="upInputEmail">
                            Alamat Email
                        </label>

                        <input type="email"
                               id="upInputEmail"
                               name="email"
                               class="al-input"
                               value="{{ old('email', $user->email) }}"
                               maxlength="190"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="al-label" for="upInputPhone">
                            Nomor Telepon / WhatsApp
                        </label>

                        <input type="text"
                               id="upInputPhone"
                               name="phone"
                               class="al-input"
                               value="{{ old('phone', $user->phone) }}"
                               maxlength="30">
                    </div>

                    <div class="col-md-6">
                        <label class="al-label" for="upInputBirth">
                            Tanggal Lahir
                        </label>

                        <input type="date"
                               id="upInputBirth"
                               name="birth_date"
                               class="al-input"
                               value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="al-label" for="upInputCity">
                            Kota Asal / Domisili
                        </label>

                        <input type="text"
                               id="upInputCity"
                               name="origin_city"
                               class="al-input"
                               value="{{ old('origin_city', $user->origin_city) }}"
                               maxlength="120">
                    </div>

                    <div class="col-12">
                        <label class="al-label" for="upInputBio">
                            Bio Singkat
                        </label>

                        <textarea id="upInputBio"
                                  name="bio"
                                  rows="3"
                                  maxlength="200"
                                  class="al-textarea">{{ old('bio', $user->bio) }}</textarea>

                        <div class="small text-al-muted text-end">
                            Maksimal 200 karakter
                        </div>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-al-primary">
                        <i class="bi bi-floppy"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('profile') }}"
                       class="btn btn-al-cream">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- TAB BOOKINGS -->
        <div id="upPaneBookings"
             class="al-card p-4 js-profile-pane d-none">

            <h2 class="h5 text-al-primary mb-2">
                Riwayat Pemesanan
            </h2>

            <p class="text-al-muted small">
                Lihat daftar pemesanan dan status perjalanan kamu.
            </p>

            <a href="{{ url('/bookings') }}"
               class="btn btn-al-primary btn-sm">
                <i class="bi bi-calendar-check me-1"></i>
                Lihat Riwayat Booking
            </a>
        </div>

        <!-- TAB SECURITY -->
        <div id="upPaneSecurity"
             class="al-card p-4 js-profile-pane d-none">

            <h2 class="h5 text-al-primary mb-3">
                Pengaturan Akun & Keamanan
            </h2>

            <div class="mb-3">
                <div class="fw-semibold">Email Akun</div>
                <div class="text-al-muted">{{ $user->email }}</div>
            </div>

            <div class="mb-3">
                <div class="fw-semibold">Status Akun</div>
                <div class="text-al-muted">
                    {{ ucfirst($user->account_status) }}
                </div>
            </div>

            <hr>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="fw-semibold">Keluar dari akun</div>
                    <div class="small text-al-muted">
                        Akhiri sesi login pada perangkat ini.
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Keluar
                    </button>
                </form>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/profile.js') }}"></script>
@endpush