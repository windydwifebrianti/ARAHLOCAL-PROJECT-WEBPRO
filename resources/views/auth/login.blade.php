@extends('layouts.auth')

@section('title', 'Masuk — ARAHLOCAL')

@section('content')
<div class="al-auth-card">
    <!-- Segmented Tab (Sesuai Proposal hal. 22) -->
    <div class="al-tabs mb-4">
        <a href="{{ url('/login') }}" class="al-tab-btn active flex-fill justify-content-center text-decoration-none">
            <i class="bi bi-box-arrow-in-right"></i>
            <span data-i18n="auth.tab_login">Masuk (Sign In)</span>
        </a>
        <a href="{{ url('/register') }}" class="al-tab-btn flex-fill justify-content-center text-decoration-none">
            <i class="bi bi-person-plus"></i>
            <span data-i18n="auth.tab_register">Daftar (Sign Up)</span>
        </a>
    </div>

    <h1 class="h4 text-al-primary mb-1" data-i18n="auth.login_title">Selamat Datang Kembali</h1>
    <p class="small text-al-muted mb-4" data-i18n="auth.login_subtitle">Lanjutkan petualangan Nusantara Anda dengan
        masuk ke akun pribadi.</p>

    <form id="alLoginForm" method="POST" action="{{ route('login.store') }}">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger small py-2" role="alert">
                <i class="bi bi-exclamation-circle-fill me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-info small py-2" role="alert">{{ session('status') }}</div>
        @endif

        <div class="mb-3">
            <label class="al-label" for="loginEmail" data-i18n="auth.email">Alamat Email</label>
            <div class="al-input-icon-wrap">
                <i class="bi bi-envelope al-input-icon"></i>
                <input type="email" name="email" id="loginEmail" class="al-input @error('email') is-invalid @enderror"
                    placeholder="nama@email.com" value="{{ old('email') }}" autocomplete="username" required autofocus>
            </div>
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="al-label mb-0" for="loginPassword" data-i18n="auth.password">Kata Sandi</label>
                <a href="#" class="small fw-semibold" data-bs-toggle="modal" data-bs-target="#alForgotModal"
                    data-i18n="auth.forgot_pw">Lupa Kata Sandi?</a>
            </div>
            <div class="al-input-icon-wrap">
                <i class="bi bi-lock al-input-icon"></i>
                <input type="password" name="password" id="loginPassword" class="al-input pe-5" placeholder="••••••••"
                    autocomplete="current-password" required>
                <button type="button" class="al-password-toggle js-toggle-pw" data-target="#loginPassword"
                    aria-label="Show/hide password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <label class="form-check small text-al-muted mb-0">
                <input type="checkbox" name="remember" value="1" id="loginRemember" class="form-check-input">
                <span class="form-check-label" data-i18n="auth.remember_me">Ingat saya di perangkat ini</span>
            </label>
        </div>

        <button type="submit" class="btn btn-al-primary w-100 py-2 mb-3">
            <span data-i18n="auth.login_btn">Masuk ke Akun</span>
            <i class="bi bi-arrow-right"></i>
        </button>

        <div class="d-flex align-items-center gap-2 my-3">
            <hr class="flex-grow-1 border-al">
            <span class="text-al-muted fw-semibold" style="font-size:11px;" data-i18n="auth.or_continue">ATAU LANJUTKAN
                DENGAN</span>
            <hr class="flex-grow-1 border-al">
        </div>

        <button type="button" id="alGoogleLoginBtn" class="btn btn-al-outline w-100 py-2 mb-3">
            <i class="bi bi-google text-danger"></i>
            <span data-i18n="auth.google_btn">Lanjutkan dengan Google (Simulasi UI)</span>
        </button>

        @if (app()->environment('local'))
        <!-- Akses cepat demo: HANYA tampil di APP_ENV=local (akun dibuat oleh DemoUserSeeder) -->
        <div class="p-3 rounded-3 bg-al-cream-soft border border-al small">
            <div class="fw-bold text-al-primary mb-2"><i class="bi bi-lightning-charge me-1"></i>Akses Cepat Demo
                (lokal):</div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-sm btn-al-cream js-demo-login"
                    data-email="raditya.pratama@email.com" data-password="Arahlocal2026">Traveler</button>
                <button type="button" class="btn btn-sm btn-al-cream js-demo-login"
                    data-email="wayan.ubud@arahlocal.id" data-password="Arahlocal2026">Tour Guide</button>
                <button type="button" class="btn btn-sm btn-al-cream js-demo-login"
                    data-email="admin@arahlocal.id" data-password="Arahlocal2026">Administrator</button>
            </div>
        </div>
        @endif

        <p class="text-center small text-al-muted mt-3 mb-0">
            <span data-i18n="auth.no_account">Belum punya akun?</span>
            <a href="{{ url('/register') }}" class="fw-bold" data-i18n="nav.sign_up">Daftar</a>
        </p>
    </form>
</div>

<!-- Modal Lupa Kata Sandi (Simulasi) -->
<div class="modal fade" id="alForgotModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-al-cream border-bottom border-al">
                <h6 class="modal-title text-al-primary fw-bold" data-i18n="auth.forgot_pw">Lupa Kata Sandi?</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="alForgotForm">
                <div class="modal-body p-3">
                    <p class="small text-al-muted mb-2">Masukkan email akun Anda untuk simulasi pengiriman tautan reset
                        kata sandi.</p>
                    <input type="email" id="forgotEmailInput" class="al-input" placeholder="nama@email.com" required>
                </div>
                <div class="modal-footer border-top border-al">
                    <button type="submit" class="btn btn-al-primary btn-sm w-100">Kirim Tautan Reset (Simulasi)</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/auth.js') }}"></script>
@endpush