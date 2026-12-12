@extends('layouts.auth')

@section('title', 'Daftar Akun — ARAHLOCAL')

@section('content')
<div class="al-auth-card" style="max-width:500px;">

    <!-- Segmented Tab -->
    <div class="al-tabs mb-4">
        <a href="{{ url('/login') }}" class="al-tab-btn flex-fill justify-content-center text-decoration-none">
            <i class="bi bi-box-arrow-in-right"></i>
            <span data-i18n="auth.tab_login">Masuk (Sign In)</span>
        </a>

        <a href="{{ url('/register') }}"
            class="al-tab-btn active flex-fill justify-content-center text-decoration-none">
            <i class="bi bi-person-plus"></i>
            <span data-i18n="auth.tab_register">Daftar (Sign Up)</span>
        </a>
    </div>

    <h1 class="h4 text-al-primary mb-1" data-i18n="auth.register_title">
        Buat Akun Baru
    </h1>

    <p class="small text-al-muted mb-4" data-i18n="auth.register_subtitle">
        Daftar sekarang untuk memesan tur autentik atau bergabung sebagai pemandu lokal.
    </p>

    <form id="alRegisterForm" method="POST" action="{{ route('register.store') }}">
        @csrf

        <!-- Laravel Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger small">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Role Selection -->
        <div class="mb-3">
            <label class="al-label" data-i18n="auth.role_label">
                Daftar Sebagai
            </label>

            <div class="row g-2">
                <div class="col-6">
                    <button type="button"
                        class="btn btn-al-primary w-100 btn-sm py-2 js-reg-role"
                        data-role="traveler">
                        <i class="bi bi-luggage"></i>
                        <span data-i18n="auth.role_traveler">Wisatawan</span>
                    </button>
                </div>

                <div class="col-6">
                    <button type="button"
                        class="btn btn-al-cream w-100 btn-sm py-2 js-reg-role"
                        data-role="guide">
                        <i class="bi bi-compass"></i>
                        <span data-i18n="auth.role_guide">Pemandu Lokal</span>
                    </button>
                </div>
            </div>

            <input type="hidden" id="regRoleInput" name="role" value="{{ old('role', request('role') === 'guide' ? 'guide' : 'traveler') }}">
        </div>

        <!-- Full Name -->
        <div class="mb-3">
            <label class="al-label" for="regFullName" data-i18n="auth.full_name">
                Nama Lengkap
            </label>

            <div class="al-input-icon-wrap">
                <i class="bi bi-person al-input-icon"></i>
                <input type="text"
                    id="regFullName"
                    name="name"
                    class="al-input"
                    placeholder="Contoh: Budi Setiawan"
                    value="{{ old('name') }}"
                    required>
            </div>
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label class="al-label" for="regEmail" data-i18n="auth.email">
                Alamat Email
            </label>

            <div class="al-input-icon-wrap">
                <i class="bi bi-envelope al-input-icon"></i>
                <input type="email"
                    id="regEmail"
                    name="email"
                    class="al-input"
                    placeholder="nama@email.com"
                    value="{{ old('email') }}"
                    required>
            </div>
        </div>

        <!-- Guide Additional Fields -->
        <div id="regGuideExtras"
            class="p-3 rounded-3 bg-al-sage-soft border border-al mb-3 d-none">

            <div class="small fw-bold text-al-primary mb-2">
                <i class="bi bi-patch-check me-1"></i>
                Informasi Pengajuan Pemandu Lokal
            </div>

            <div class="row g-2">
                <div class="col-sm-6">
                    <label class="al-label small" for="regGuideCity">
                        Kota / Wilayah Layanan
                    </label>

                    <input type="text"
                        id="regGuideCity"
                        name="guide_city"
                        class="al-input py-2"
                        placeholder="Ubud, Bali"
                        value="{{ old('guide_city') }}">
                </div>

                <div class="col-sm-6">
                    <label class="al-label small" for="regGuideLicense">
                        No. Lisensi HPI / KTP (Simulasi)
                    </label>

                    <input type="text"
                        id="regGuideLicense"
                        class="al-input py-2"
                        placeholder="HPI-BLI-XXXX">
                </div>
            </div>

            <div class="small text-al-muted mt-2">
                Pendaftaran pemandu akan masuk ke antrean verifikasi Administrator (simulasi frontend).
            </div>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label class="al-label" for="regPassword" data-i18n="auth.password">
                Kata Sandi
            </label>

            <div class="al-input-icon-wrap">
                <i class="bi bi-lock al-input-icon"></i>

                <input type="password"
                    id="regPassword"
                    name="password"
                    class="al-input pe-5"
                    placeholder="Minimal 8 karakter"
                    required>

                <button type="button"
                    class="al-password-toggle js-toggle-pw"
                    data-target="#regPassword"
                    aria-label="Show/hide password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <!-- Password Strength -->
            <div class="d-flex flex-wrap gap-2 mt-2">
                <span class="al-pw-chip" id="pwRuleLen">
                    <i class="bi bi-check-circle"></i>
                    <span data-i18n="auth.pw_rule_len">Min 8 karakter</span>
                </span>

                <span class="al-pw-chip" id="pwRuleUpper">
                    <i class="bi bi-check-circle"></i>
                    <span data-i18n="auth.pw_rule_upper">Huruf besar (A-Z)</span>
                </span>

                <span class="al-pw-chip" id="pwRuleNum">
                    <i class="bi bi-check-circle"></i>
                    <span data-i18n="auth.pw_rule_num">Angka (0-9)</span>
                </span>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label class="al-label" for="regConfirmPassword" data-i18n="auth.confirm_password">
                Konfirmasi Kata Sandi
            </label>

            <div class="al-input-icon-wrap">
                <i class="bi bi-shield-check al-input-icon"></i>

                <input type="password"
                    id="regConfirmPassword"
                    name="password_confirmation"
                    class="al-input pe-5"
                    placeholder="Ulangi kata sandi"
                    required>

                <button type="button"
                    class="al-password-toggle js-toggle-pw"
                    data-target="#regConfirmPassword"
                    aria-label="Show/hide password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>

            <div id="regMatchHint" class="small mt-1 d-none"></div>
        </div>

        <!-- Terms and Conditions -->
        <div class="form-check mb-4">
            <input class="form-check-input"
                type="checkbox"
                id="regAgreeTerms"
                name="terms"
                value="1"
                required
                {{ old('terms') ? 'checked' : '' }}>

            <label class="form-check-label small text-al-muted"
                for="regAgreeTerms"
                data-i18n="auth.agree_terms">
                Saya menyetujui Syarat &amp; Ketentuan serta Kebijakan Privasi ARAHLOCAL.
            </label>
        </div>

        <!-- Frontend Error Box -->
        <div id="regErrorBox"
            class="alert alert-danger small py-2 d-none mb-3">
        </div>

        <!-- Register Button -->
        <button type="submit" class="btn btn-al-primary w-100 py-2 mb-3">
            <span data-i18n="auth.register_btn">Buat Akun Sekarang</span>
            <i class="bi bi-arrow-right"></i>
        </button>

        <!-- Divider -->
        <div class="d-flex align-items-center gap-2 my-3">
            <hr class="flex-grow-1 border-al">

            <span class="text-al-muted fw-semibold"
                style="font-size:11px;"
                data-i18n="auth.or_continue">
                ATAU LANJUTKAN DENGAN
            </span>

            <hr class="flex-grow-1 border-al">
        </div>

        <!-- Google Register Simulation -->
        <button type="button"
            id="alGoogleRegBtn"
            class="btn btn-al-outline w-100 py-2">
            <i class="bi bi-google text-danger"></i>
            <span data-i18n="auth.google_reg_btn">
                Daftar dengan Google (Simulasi UI)
            </span>
        </button>

        <!-- Login Link -->
        <p class="text-center small text-al-muted mt-3 mb-0">
            <span data-i18n="auth.have_account">Sudah punya akun?</span>
            <a href="{{ url('/login') }}"
                class="fw-bold"
                data-i18n="nav.sign_in">
                Masuk
            </a>
        </p>

    </form>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/auth.js') }}"></script>
@endpush
