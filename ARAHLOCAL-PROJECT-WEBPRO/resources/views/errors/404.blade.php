@extends('layouts.app')

@section('title', '404 — Halaman Tidak Ditemukan | ARAHLOCAL')

@section('content')
<section class="al-section">
  <div class="container">
    <div class="al-empty-state mx-auto" style="max-width:560px;">
      <div class="al-kpi-icon mx-auto mb-3" style="width:64px;height:64px;font-size:28px;">
        <i class="bi bi-compass"></i>
      </div>
      <h2 class="text-al-primary mb-2">Halaman Tidak Ditemukan (404)</h2>
      <p class="text-al-muted mb-4">Maaf, rute yang Anda tuju tidak tersedia. Kembali ke beranda atau jelajahi pemandu lokal terverifikasi di Indonesia.</p>
      <div class="d-flex justify-content-center gap-2 flex-wrap">
        <a href="{{ url('/') }}" class="btn btn-al-primary" data-i18n="nav.back_home">Kembali ke Beranda</a>
        <a href="{{ url('/guides') }}" class="btn btn-al-outline" data-i18n="nav.find_guide">Cari Pemandu</a>
      </div>
    </div>
  </div>
</section>
@endsection
