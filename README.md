# ARAHLOCAL — Frontend Website (Laravel Blade + Bootstrap 5 + jQuery)

**Tagline:** *"Temukan Indonesia Lewat Mata Pemandu Lokal."* / *"Discover Indonesia, Locally."*

Proyek ini adalah implementasi **Frontend Only** untuk website marketplace pemandu wisata lokal **ARAHLOCAL** (Tugas Besar Pemrograman Web Kelompok 7 — S1 Teknologi Informasi, Telkom University 2026).

## Teknologi
- Laravel 12 (PHP 8.2+), MySQL/MariaDB
- Blade, Bootstrap 5.3, jQuery 3.7 (dimuat dari CDN, tidak perlu `npm run build`)

## Cara Menjalankan
1. `composer install`
2. Salin `.env.example` menjadi `.env`, atur `DB_*`
3. `php artisan key:generate`
4. Buat database kosong `arahlocal`, lalu `php artisan migrate --seed`
5. `php artisan serve`, buka http://127.0.0.1:8000
6. (Opsional) `php artisan schedule:work` untuk kedaluwarsa booking otomatis

### Akun demo (hanya dibuat saat `APP_ENV=local`)
| Email | Password |
|---|---|
| `raditya.pratama@email.com` | `Arahlocal2026` |

Login hanya untuk Traveler.

### Tes
`php artisan test`

Menandai booking selesai untuk mencoba fitur ulasan: `php artisan bookings:demo-complete KODE_BOOKING`

## Deploy (production)
Set di server: `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL`, `DB_*`,
`PAYMENT_SERVER_KEY` (string acak panjang). Document root harus folder `public/`.

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force --seed   # seed cukup pertama kali
php artisan optimize
```

Pembayaran masih **simulator**. Untuk demo di server set `PAYMENT_SIMULATOR_ENABLED=true`
(siapa pun bisa "membayar" tanpa uang; jangan dipakai untuk transaksi sungguhan).
Cron opsional: `* * * * * cd /path/app && php artisan schedule:run`

## Halaman
- `/`, `/about`, `/guides`, `/guides/{id}`
- `/login`, `/register`, `/profile`
- `/booking/{id}`, `/bookings`, `/bookings/{kode}`

## Catatan
- Chat pemandu masih simulasi di browser.
- Galeri, sertifikasi, bahasa, dan spesialisasi guide masih dari data contoh (`public/js/mock-data.js`).
- Login Google dan reset kata sandi belum tersedia.
