
@extends('layouts.auth')

@section('title', 'Masuk — ARAHLOCAL')

@section('content')

<div class="al-auth-card">

    <!-- Tab Login dan Register -->
    <div class="al-tabs mb-4">

        <a
            href="{{ route('login') }}"
            class="al-tab-btn active flex-fill justify-content-center text-decoration-none"
        >

            <i class="bi bi-box-arrow-in-right"></i>
            <span>Masuk (Sign In)</span>

        </a>

        <a
            href="{{ route('register') }}"
            class="al-tab-btn flex-fill justify-content-center text-decoration-none"
        >

            <i class="bi bi-person-plus"></i>
            <span>Daftar (Sign Up)</span>

        </a>

    </div>

    <!-- Judul -->
    <h1 class="h4 text-al-primary mb-1">
        Selamat Datang Kembali
    </h1>

    <p class="small text-al-muted mb-4">

        Lanjutkan petualangan Nusantara Anda
        dengan masuk ke akun Traveler ARAHLOCAL.

    </p>

    <!-- Pesan Error -->
    @if ($errors->any())

        <div class="alert alert-danger small">

            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach

        </div>

    @endif

    <!-- Pesan Success -->
    @if (session('success'))

        <div class="alert alert-success small">
            {{ session('success') }}
        </div>

    @endif

    <!-- Form Login -->
    <form
        id="alLoginForm"
        method="POST"
        action="{{ route('login.store') }}"
    >

        @csrf

        <!-- Email -->
        <div class="mb-3">

            <label
                class="al-label"
                for="loginEmail"
            >
                Alamat Email
            </label>

            <div class="al-input-icon-wrap">

                <i class="bi bi-envelope al-input-icon"></i>

                <input
                    type="email"
                    name="email"
                    id="loginEmail"
                    class="al-input"
                    placeholder="nama@email.com"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >

            </div>

        </div>

        <!-- Password -->
        <div class="mb-3">

            <label
                class="al-label"
                for="loginPassword"
            >
                Kata Sandi
            </label>

            <div class="al-input-icon-wrap">

                <i class="bi bi-lock al-input-icon"></i>

                <input
                    type="password"
                    name="password"
                    id="loginPassword"
                    class="al-input pe-5"
                    placeholder="Masukkan kata sandi"
                    required
                >

                <button
                    type="button"
                    class="al-password-toggle js-toggle-pw"
                    data-target="#loginPassword"
                    aria-label="Tampilkan atau sembunyikan password"
                >

                    <i class="bi bi-eye"></i>

                </button>

            </div>

        </div>

        <!-- Remember Me -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <label class="form-check small text-al-muted mb-0">

                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    id="loginRemember"
                    class="form-check-input"
                >

                <span class="form-check-label">
                    Ingat saya di perangkat ini
                </span>

            </label>

        </div>

        <!-- Tombol Login -->
        <button
            type="submit"
            class="btn btn-al-primary w-100 py-2 mb-3"
        >

            Masuk ke Akun

            <i class="bi bi-arrow-right"></i>

        </button>

        <!-- Link Register -->
        <p class="text-center small text-al-muted mt-3 mb-0">

            Belum punya akun?

            <a
                href="{{ route('register') }}"
                class="fw-bold"
            >
                Daftar sekarang
            </a>

        </p>

    </form>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/auth.js') }}"></script>
@endpush
