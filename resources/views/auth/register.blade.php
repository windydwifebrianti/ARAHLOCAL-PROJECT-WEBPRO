
@extends('layouts.auth')

@section('title', 'Daftar Akun — ARAHLOCAL')

@section('content')

    <div class="al-auth-card" style="max-width:500px;">

        <!-- Tab Login dan Register -->
        <div class="al-tabs mb-4">

            <a href="{{ route('login') }}"
               class="al-tab-btn flex-fill justify-content-center text-decoration-none">

                <i class="bi bi-box-arrow-in-right"></i>
                <span>Masuk (Sign In)</span>

            </a>

            <a href="{{ route('register') }}"
               class="al-tab-btn active flex-fill justify-content-center text-decoration-none">

                <i class="bi bi-person-plus"></i>
                <span>Daftar (Sign Up)</span>

            </a>

        </div>

        <!-- Judul -->
        <h1 class="h4 text-al-primary mb-1">
            Buat Akun Traveler
        </h1>

        <p class="small text-al-muted mb-4">
            Daftar sekarang untuk menemukan dan memesan
            pengalaman wisata bersama pemandu lokal Indonesia.
        </p>

        <!-- Pesan Error -->
        @if ($errors->any())

            <div class="alert alert-danger small">

                <strong>Registrasi gagal!</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        <!-- Pesan Success -->
        @if (session('success'))

            <div class="alert alert-success small">
                {{ session('success') }}
            </div>

        @endif

        <!-- Form Registrasi -->
        <form
            id="alRegisterForm"
            method="POST"
            action="{{ route('register.store') }}"
        >

            @csrf

            <!-- Nama Lengkap -->
            <div class="mb-3">

                <label class="al-label" for="regFullName">
                    Nama Lengkap
                </label>

                <div class="al-input-icon-wrap">

                    <i class="bi bi-person al-input-icon"></i>

                    <input
                        type="text"
                        id="regFullName"
                        name="name"
                        class="al-input"
                        placeholder="Contoh: Budi Setiawan"
                        value="{{ old('name') }}"
                        maxlength="120"
                        required
                    >

                </div>

            </div>

            <!-- Email -->
            <div class="mb-3">

                <label class="al-label" for="regEmail">
                    Alamat Email
                </label>

                <div class="al-input-icon-wrap">

                    <i class="bi bi-envelope al-input-icon"></i>

                    <input
                        type="email"
                        id="regEmail"
                        name="email"
                        class="al-input"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        required
                    >

                </div>

            </div>

            <!-- Password -->
            <div class="mb-3">

                <label class="al-label" for="regPassword">
                    Kata Sandi
                </label>

                <div class="al-input-icon-wrap">

                    <i class="bi bi-lock al-input-icon"></i>

                    <input
                        type="password"
                        id="regPassword"
                        name="password"
                        class="al-input pe-5"
                        placeholder="Minimal 8 karakter"
                        required
                    >

                    <button
                        type="button"
                        class="al-password-toggle js-toggle-pw"
                        data-target="#regPassword"
                        aria-label="Tampilkan atau sembunyikan password"
                    >
                        <i class="bi bi-eye"></i>
                    </button>

                </div>

                <small class="text-al-muted">
                    Gunakan minimal 8 karakter, huruf besar,
                    huruf kecil, dan angka.
                </small>

            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-3">

                <label class="al-label" for="regConfirmPassword">
                    Konfirmasi Kata Sandi
                </label>

                <div class="al-input-icon-wrap">

                    <i class="bi bi-shield-check al-input-icon"></i>

                    <input
                        type="password"
                        id="regConfirmPassword"
                        name="password_confirmation"
                        class="al-input pe-5"
                        placeholder="Ulangi kata sandi"
                        required
                    >

                    <button
                        type="button"
                        class="al-password-toggle js-toggle-pw"
                        data-target="#regConfirmPassword"
                        aria-label="Tampilkan atau sembunyikan password"
                    >
                        <i class="bi bi-eye"></i>
                    </button>

                </div>

            </div>

            <!-- Persetujuan -->
            <div class="form-check mb-4">

                <input
                    class="form-check-input"
                    type="checkbox"
                    id="regAgreeTerms"
                    name="terms"
                    value="1"
                    @checked(old('terms'))
                    required
                >

                <label
                    class="form-check-label small text-al-muted"
                    for="regAgreeTerms"
                >

                    Saya menyetujui Syarat dan Ketentuan
                    serta Kebijakan Privasi ARAHLOCAL.

                </label>

            </div>

            <!-- Tombol Registrasi -->
            <button
                type="submit"
                class="btn btn-al-primary w-100 py-2 mb-3"
            >

                Buat Akun Sekarang

                <i class="bi bi-arrow-right"></i>

            </button>

            <!-- Link Login -->
            <p class="text-center small text-al-muted mt-3 mb-0">

                Sudah punya akun?

                <a
                    href="{{ route('login') }}"
                    class="fw-bold"
                >
                    Masuk
                </a>

            </p>

        </form>

    </div>

@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}"></script>
@endpush
