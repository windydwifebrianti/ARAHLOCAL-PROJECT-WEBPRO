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

## Cara Menjalankan (Laravel + MySQL)
1. `composer install`
2. Salin `.env.example` → `.env` (atau pakai `.env` yang ada), atur `DB_*`, lalu `php artisan key:generate`
3. Buat database kosong `arahlocal` di MySQL, lalu jalankan:
   ```bash
   php artisan migrate:fresh --seed
   ```
   Seeder membuat 10 guide contoh, akun demo, dan jadwal mingguan guide.
4. `php artisan serve` → buka **http://127.0.0.1:8000**
5. (Opsional) `php artisan schedule:work` agar booking yang tidak dibayar otomatis kedaluwarsa.

### Akun Demo (dibuat `DemoUserSeeder` / `AdminUserSeeder`)
| Peran | Email | Password |
|---|---|---|
| Traveler | `raditya.pratama@email.com` | `Arahlocal2026` |
| Tour Guide | `wayan.ubud@arahlocal.id` | `Arahlocal2026` |
| Admin | `admin@arahlocal.id` | `Arahlocal2026` |

> Ganti password akun demo/admin sebelum dipakai di luar lokal. Tombol "Akses Cepat Demo" di halaman login hanya tampil saat `APP_ENV=local`.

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

## Catatan
- Login, registrasi, profil, booking, dan pembayaran (simulator) sudah memakai backend Laravel + MySQL.
- Katalog guide, chat, dashboard guide/admin masih memakai **mock data** di `localStorage` browser (`public/js/mock-data.js`).
- Notifikasi booking baru tersimpan jika tabel `user_notifications` sudah ada (dari branch notifikasi); jika belum, dilewati tanpa error.
