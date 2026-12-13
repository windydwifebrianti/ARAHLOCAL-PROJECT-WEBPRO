@extends('layouts.app')

@section('title', 'Profil Saya — ARAHLOCAL')

@section('content')

@php
    $initialTab = $errors->hasAny([
        'current_password',
        'password'
    ]) ? 'security' : 'personal';
@endphp

<section
    class="py-4 py-lg-5 bg-al-cream-soft"
    id="profileRoot"
    data-initial-tab="{{ $initialTab }}"
>
    <div class="container">

        <!-- Flash Message -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4">
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                ></button>
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger mb-4">

                <strong>Terjadi kesalahan:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        <!-- PROFILE HEADER -->
        <div
            class="al-card p-4 mb-4"
            style="background:linear-gradient(135deg, #F2F7F3 0%, #FAF8EF 100%);"
        >

            <div class="row align-items-center g-3">

                <div class="col-lg-8">

                    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">

                        <div class="position-relative">

                            <img
                                id="upAvatarImg"
                                src="{{ asset('images/avatars/traveler-raditya.jpg') }}"
                                alt="Avatar Traveler"
                                class="rounded-4 border border-2 border-white shadow-sm"
                                style="width:86px;height:86px;object-fit:cover;"
                            >

                        </div>

                        <div>

                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">

                                <h1 class="h3 mb-0 text-al-primary">
                                    {{ $user->name }}
                                </h1>

                                <span class="al-badge al-badge-verified">
                                    Traveler
                                </span>

                            </div>

                            <div class="d-flex flex-wrap gap-3 small text-al-muted">

                                <span>
                                    <i class="bi bi-envelope me-1"></i>
                                    {{ $user->email }}
                                </span>

                                <span>
                                    <i class="bi bi-telephone me-1"></i>
                                    {{ $user->phone ?? 'Belum diisi' }}
                                </span>

                                <span>
                                    <i class="bi bi-calendar3 me-1"></i>
                                    Member sejak
                                    {{ $user->created_at->format('d M Y') }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-lg-4 text-lg-end">

                    <button
                        type="button"
                        id="upQuickEditBtn"
                        class="btn btn-al-primary btn-sm px-3"
                    >

                        <i class="bi bi-pencil-square"></i>
                        Edit Profil

                    </button>

                </div>

            </div>

            <!-- PROFILE STATISTICS -->
            <div class="row g-3 mt-3 pt-3 border-top border-al">

                <div class="col-6 col-md-3">

                    <div class="bg-white rounded-3 p-3 border border-al">

                        <div class="small text-al-muted">
                            Total Booking
                        </div>

                        <div class="h4 mb-0 text-al-primary">
                            {{ $bookingStats['total'] }}
                        </div>

                    </div>

                </div>

                <div class="col-6 col-md-3">

                    <div class="bg-white rounded-3 p-3 border border-al">

                        <div class="small text-al-muted">
                            Perjalanan Mendatang
                        </div>

                        <div class="h4 mb-0 text-al-primary">
                            {{ $bookingStats['upcoming'] }}
                        </div>

                    </div>

                </div>

                <div class="col-6 col-md-3">

                    <div class="bg-white rounded-3 p-3 border border-al">

                        <div class="small text-al-muted">
                            Perjalanan Selesai
                        </div>

                        <div class="h4 mb-0 text-al-primary">
                            {{ $bookingStats['completed'] }}
                        </div>

                    </div>

                </div>

                <div class="col-6 col-md-3">

                    <div class="bg-white rounded-3 p-3 border border-al">

                        <div class="small text-al-muted">
                            Guide Favorit
                        </div>

                        <div class="h4 mb-0 text-al-primary">
                            {{ $favoriteCount }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- PROFILE TABS -->
        <div class="al-tabs mb-4" role="tablist">

            <button
                type="button"
                class="al-tab-btn active js-profile-tab"
                data-tab="personal"
            >

                <i class="bi bi-person-lines-fill"></i>
                Informasi Pribadi

            </button>

            <button
                type="button"
                class="al-tab-btn js-profile-tab"
                data-tab="bookings"
            >

                <i class="bi bi-bag-check"></i>
                Riwayat Pemesanan

                <span class="badge bg-al-primary rounded-pill">
                    {{ $bookingStats['total'] }}
                </span>

            </button>

            <button
                type="button"
                class="al-tab-btn js-profile-tab"
                data-tab="security"
            >

                <i class="bi bi-sliders"></i>
                Pengaturan Akun & Keamanan

            </button>

        </div>

        <!-- TAB 1: PERSONAL INFORMATION -->
        <div
            id="upPanePersonal"
            class="al-card p-4 js-profile-pane"
        >

            <h2 class="h5 text-al-primary mb-1">
                Informasi Pribadi
            </h2>

            <p class="small text-al-muted mb-4">
                Kelola informasi pribadi akun Traveler ARAHLOCAL.
            </p>

            <form
                id="upPersonalForm"
                method="POST"
                action="{{ route('profile.update') }}"
            >

                @csrf
                @method('PATCH')

                <div class="row g-3">

                    <!-- Name -->
                    <div class="col-md-6">

                        <label class="al-label" for="upInputName">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="upInputName"
                            name="name"
                            class="al-input"
                            maxlength="120"
                            value="{{ old('name', $user->name) }}"
                            required
                        >

                    </div>

                    <!-- Email -->
                    <div class="col-md-6">

                        <label class="al-label" for="upInputEmail">
                            Alamat Email
                        </label>

                        <input
                            type="email"
                            id="upInputEmail"
                            name="email"
                            class="al-input"
                            maxlength="190"
                            value="{{ old('email', $user->email) }}"
                            required
                        >

                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">

                        <label class="al-label" for="upInputPhone">
                            Nomor Telepon / WhatsApp
                        </label>

                        <input
                            type="text"
                            id="upInputPhone"
                            name="phone"
                            class="al-input"
                            maxlength="30"
                            value="{{ old('phone', $user->phone) }}"
                        >

                    </div>

                    <!-- Birth Date -->
                    <div class="col-md-6">

                        <label class="al-label" for="upInputBirth">
                            Tanggal Lahir
                        </label>

                        <input
                            type="date"
                            id="upInputBirth"
                            name="birth_date"
                            class="al-input"
                            value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}"
                        >

                    </div>

                    <!-- City -->
                    <div class="col-md-6">

                        <label class="al-label" for="upInputCity">
                            Kota Asal / Domisili
                        </label>

                        <input
                            type="text"
                            id="upInputCity"
                            name="origin_city"
                            class="al-input"
                            maxlength="120"
                            value="{{ old('origin_city', $user->origin_city) }}"
                        >

                    </div>

                    <!-- Bio -->
                    <div class="col-12">

                        <div class="d-flex justify-content-between">

                            <label
                                class="al-label"
                                for="upInputBio"
                            >
                                Bio Singkat Traveler
                            </label>

                            <span class="small text-al-muted">
                                <span id="upBioCount">0</span>
                                / 200 karakter
                            </span>

                        </div>

                        <textarea
                            id="upInputBio"
                            name="bio"
                            rows="3"
                            maxlength="200"
                            class="al-textarea"
                        >{{ old('bio', $user->bio) }}</textarea>

                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">

                    <button
                        type="submit"
                        class="btn btn-al-primary"
                    >

                        <i class="bi bi-floppy"></i>
                        Simpan Perubahan

                    </button>

                    <button
                        type="button"
                        id="upCancelPersonalBtn"
                        class="btn btn-al-cream"
                    >
                        Batal
                    </button>

                </div>

            </form>

        </div>

        <!-- TAB 2: BOOKING HISTORY -->
        <div
            id="upPaneBookings"
            class="al-card p-4 js-profile-pane d-none"
        >

            <h2 class="h5 text-al-primary mb-1">
                Riwayat Pemesanan
            </h2>

            <p class="small text-al-muted mb-4">
                Lihat dan kelola seluruh perjalanan yang telah kamu pesan.
            </p>

            <div class="row g-3 mb-4">

                <div class="col-md-4">

                    <div class="bg-al-cream-soft rounded-3 p-3 border border-al">

                        <div class="small text-al-muted">
                            Total Booking
                        </div>

                        <div class="h4 mb-0 text-al-primary">
                            {{ $bookingStats['total'] }}
                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="bg-al-cream-soft rounded-3 p-3 border border-al">

                        <div class="small text-al-muted">
                            Mendatang
                        </div>

                        <div class="h4 mb-0 text-al-primary">
                            {{ $bookingStats['upcoming'] }}
                        </div>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="bg-al-cream-soft rounded-3 p-3 border border-al">

                        <div class="small text-al-muted">
                            Selesai
                        </div>

                        <div class="h4 mb-0 text-al-primary">
                            {{ $bookingStats['completed'] }}
                        </div>

                    </div>

                </div>

            </div>

            <a
                href="{{ route('bookings.index') }}"
                class="btn btn-al-primary"
            >

                <i class="bi bi-calendar-check me-1"></i>
                Lihat Semua Riwayat Booking

            </a>

            <p class="small text-al-muted mt-3 mb-0">
                Rincian booking akan ditampilkan dari data database
                yang dikelola oleh modul Booking.
            </p>

        </div>

        <!-- TAB 3: ACCOUNT SECURITY -->
        <div
            id="upPaneSecurity"
            class="al-card p-4 js-profile-pane d-none"
        >

            <h2 class="h5 text-al-primary mb-1">
                Pengaturan Akun & Keamanan
            </h2>

            <p class="small text-al-muted mb-4">
                Kelola keamanan akun ARAHLOCAL kamu.
            </p>

            <!-- CHANGE PASSWORD -->
            <div class="p-4 rounded-4 bg-al-cream-soft border border-al mb-4">

                <h6 class="fw-bold text-al-primary mb-1">

                    <i class="bi bi-shield-lock me-2"></i>
                    Ubah Kata Sandi

                </h6>

                <p class="small text-al-muted mb-3">
                    Masukkan password saat ini dan password baru.
                </p>

                <form
                    id="upPasswordForm"
                    method="POST"
                    action="{{ route('profile.password.update') }}"
                    class="row g-3"
                >

                    @csrf
                    @method('PATCH')

                    <div class="col-md-4">

                        <label class="al-label" for="upCurPw">
                            Password Saat Ini
                        </label>

                        <input
                            type="password"
                            name="current_password"
                            id="upCurPw"
                            class="al-input"
                            required
                        >

                    </div>

                    <div class="col-md-4">

                        <label class="al-label" for="upNewPw">
                            Password Baru
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="upNewPw"
                            class="al-input"
                            required
                        >

                    </div>

                    <div class="col-md-4">

                        <label class="al-label" for="upConfirmPw">
                            Konfirmasi Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="upConfirmPw"
                            class="al-input"
                            required
                        >

                    </div>

                    <div class="col-12">

                        <button
                            type="submit"
                            class="btn btn-al-primary btn-sm px-4"
                        >
                            Perbarui Password
                        </button>

                    </div>

                </form>

            </div>

            <!-- LANGUAGE PREFERENCE -->
            <div class="p-4 rounded-4 bg-white border border-al mb-4">

                <h6 class="fw-bold text-al-primary mb-1">
                    Preferensi Bahasa Antarmuka
                </h6>

                <p class="small text-al-muted mb-3">
                    Pilih bahasa yang digunakan pada website.
                </p>

                <div class="al-lang-switcher">

                    <button
                        type="button"
                        class="al-lang-btn active"
                        data-lang="id"
                    >
                        Bahasa Indonesia (ID)
                    </button>

                    <button
                        type="button"
                        class="al-lang-btn"
                        data-lang="en"
                    >
                        English (EN)
                    </button>

                </div>

            </div>

            <!-- LOGOUT -->
            <div class="p-3 rounded-3 bg-white border border-al mb-3">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                    <div>

                        <div class="fw-bold small">
                            Keluar dari Sesi Ini
                        </div>

                        <div class="small text-al-muted">
                            Akhiri sesi aktif pada perangkat ini.
                        </div>

                    </div>

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="btn btn-al-outline btn-sm text-danger border-danger"
                        >

                            <i class="bi bi-box-arrow-right me-1"></i>
                            Keluar Akun

                        </button>

                    </form>

                </div>

            </div>

            <!-- DELETE ACCOUNT -->
            <div
                class="p-4 rounded-4 border"
                style="background:var(--al-danger-soft);border-color:#F2C5C5!important;"
            >

                <h6 class="fw-bold text-danger mb-1">

                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Zona Bahaya Akun

                </h6>

                <p class="small text-al-muted mb-3">
                    Tutup akun ARAHLOCAL kamu secara permanen.
                </p>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 rounded-3 bg-white border border-danger">

                    <div>

                        <div class="fw-bold small text-danger">
                            Tutup Akun ARAHLOCAL
                        </div>

                        <div class="small text-al-muted">
                            Data pribadi akan dianonimkan dan akun tidak
                            dapat digunakan untuk login kembali.
                        </div>

                    </div>

                    <button
                        type="button"
                        class="btn btn-al-danger btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#upDeleteAccModal"
                    >

                        <i class="bi bi-trash me-1"></i>
                        Tutup Akun

                    </button>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- DELETE ACCOUNT MODAL -->
<div
    class="modal fade"
    id="upDeleteAccModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content rounded-4 border-0 shadow">

            <div class="modal-header bg-danger text-white">

                <h6 class="modal-title fw-bold">

                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Konfirmasi Penutupan Akun

                </h6>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                ></button>

            </div>

            <form
                id="upDeleteAccForm"
                method="POST"
                action="{{ route('profile.destroy') }}"
            >

                @csrf
                @method('DELETE')

                <div class="modal-body p-4">

                    <p class="small text-al-muted">

                        Tindakan ini akan menutup akun dan
                        menganonimkan informasi pribadi kamu.
                        Masukkan password untuk melanjutkan.

                    </p>

                    <label class="al-label" for="upDeletePwInput">
                        Password Saat Ini
                    </label>

                    <input
                        type="password"
                        name="current_password"
                        id="upDeletePwInput"
                        class="al-input"
                        required
                    >

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-al-cream btn-sm"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn btn-danger btn-sm"
                    >
                        Ya, Tutup Akun
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/profile.js') }}"></script>
@endpush
