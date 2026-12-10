# ARAHLOCAL — Frontend Website (Laravel Blade + Bootstrap 5 + jQuery)

**Tagline:** *"Temukan Indonesia Lewat Mata Pemandu Lokal."* / *"Discover Indonesia, Locally."*

Proyek ini adalah implementasi **Frontend Only** untuk website marketplace pemandu wisata lokal **ARAHLOCAL** (Tugas Besar Pemrograman Web Kelompok 7 — S1 Teknologi Informasi, Telkom University 2026).

## Teknologi Frontend
- **Laravel Blade Templates** (`resources/views/**/*.blade.php`)
- **HTML5 & CSS3** (Design System *Tropical Nature*)
- **Bootstrap 5.3 & Bootstrap Icons**
- **JavaScript & jQuery 3.7** (simulasi interaksi, filter, booking, chat, dashboard, `localStorage`)
- **Google Fonts:** Plus Jakarta Sans (Heading) & DM Sans (Body)
- **Sistem Bilingual:** Default **Bahasa Indonesia (`ID`)**, alternatif **English (`EN`)**

## Cara Menjalankan Preview Lokal
Pastikan PHP (XAMPP) tersedia di PATH, lalu jalankan salah satu cara berikut:
1. Klik dua kali file `start-preview.bat`, atau
2. Jalankan melalui terminal di folder `D:\ARAHLOCAL`:
   ```powershell
   php -S 127.0.0.1:8000 -t public public\index.php
   ```
3. Buka browser dan kunjungi: **http://127.0.0.1:8000**

## Daftar Halaman Frontend
- `/` — Homepage
- `/guides` — Find a Guide (Search, Filter, Sorting, Pagination)
- `/guides/{id}` — Guide Profile (contoh `/guides/1`, `/guides/7`)
- `/about` — About Us
- `/login` — Login
- `/register` — Sign Up (Traveler & Tour Guide)
- `/profile` — User Profile (3 Tab: Informasi Pribadi, Riwayat Pemesanan, Akun & Keamanan)
- `/bookings` — Booking History (Filter status, Detail, Cancel, Review)
- `/booking/{id}` — Booking & Checkout (Kalender, Zona Waktu, Simulasi Pembayaran, Konfirmasi)
- `/guide/dashboard` — Tour Guide Dashboard
- `/admin/dashboard` — Administrator Dashboard

## Catatan Simulasi Frontend
Seluruh data (pemandu, booking, pembayaran, chat, review, verifikasi admin) bersifat **mock data frontend** yang disimpan di `localStorage` browser dan belum terhubung ke database MySQL, Stripe, atau WhatsApp API.
