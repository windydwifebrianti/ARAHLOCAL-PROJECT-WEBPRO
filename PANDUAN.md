# Panduan ARAHLOCAL: dari nol sampai push dan deploy

## Step 0 — Siapkan alat
- PHP 8.2 atau lebih baru (di Windows paling mudah lewat Laragon atau XAMPP), ekstensi `pdo_mysql`, `mbstring`, `openssl`
- Composer, Git, MySQL/MariaDB
- Cek: `php -v`, `composer -V`, `git --version`

## Step 1 — Ekstrak
Ekstrak `ARAHLOCAL-integrasi.zip`, lalu buka terminal di folder `ARAHLOCAL-PROJECT-WEBPRO`.
Jangan hapus folder tersembunyi `.git` (berisi riwayat commit semua anggota).

## Step 2 — Install dependency
    composer install

## Step 3 — Konfigurasi
    copy .env.example .env        (Mac/Linux: cp .env.example .env)
    php artisan key:generate
Buka `.env`, sesuaikan `DB_USERNAME` dan `DB_PASSWORD`.

## Step 4 — Database
Nyalakan MySQL, buat database kosong bernama `arahlocal`, lalu:

    php artisan migrate:fresh --seed
`migrate:fresh` MENGHAPUS semua tabel di database itu. Pakai hanya di lokal.

## Step 5 — Jalankan
    php artisan serve
Buka http://127.0.0.1:8000

## Step 6 — Cek fitur
1. Daftar akun baru, atau login `raditya.pratama@email.com` / `Arahlocal2026`
2. Cari Pemandu: kata kunci, filter lokasi/gender/rating/harga, urutkan, halaman 2
3. Buka profil guide, simpan favorit, cek angka favorit di Profil
4. Pesan: pilih tanggal, jam, titik temu, metode bayar, "Simulasikan pembayaran berhasil"
5. Riwayat Booking: buka detail, batalkan salah satu
6. Ulasan: `php artisan bookings:demo-complete KODE`, buka detail booking, klik Beri Ulasan
7. Ubah profil, ganti password, kirim laporan bantuan, cek notifikasi, logout

## Step 7 — Tes otomatis
    php artisan test

## Step 8 — Push ke GitHub
    git status
    git log --oneline --graph -10
    git remote -v
    git push origin main
- Login GitHub sebagai `windydwifebrianti` (atau collaborator) saat diminta.
- Kalau ditolak karena `main` di GitHub sudah berubah, JANGAN pakai `--force`. Jalankan `git pull --no-rebase origin main`, selesaikan konflik, tes lagi, lalu push.
- Lebih aman lewat Pull Request: `git push origin main:integrasi`, lalu buat PR di GitHub.

## Step 9 — Deploy (contoh: Railway)
1. railway.com > New Project > Deploy from GitHub repo > pilih repo ini
2. Tambah service database MySQL di project yang sama
3. Di service aplikasi, buka Variables:

        APP_NAME=ARAHLOCAL
        APP_ENV=production
        APP_DEBUG=false
        APP_KEY=(hasil `php artisan key:generate --show`)
        APP_URL=https://domain-anda
        DB_CONNECTION=mysql
        DB_HOST=${{MySQL.MYSQLHOST}}
        DB_PORT=${{MySQL.MYSQLPORT}}
        DB_DATABASE=${{MySQL.MYSQLDATABASE}}
        DB_USERNAME=${{MySQL.MYSQLUSER}}
        DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
        SESSION_DRIVER=database
        CACHE_STORE=database
        LOG_CHANNEL=stderr
        PAYMENT_DRIVER=simulator
        PAYMENT_SERVER_KEY=(string acak panjang)
        PAYMENT_SIMULATOR_ENABLED=true

4. Settings > Deploy > Pre-Deploy Command:

        php artisan migrate --force --seed && php artisan optimize

   Setelah deploy pertama berhasil, hapus `--seed` (seeder mengulang data contoh).
5. Settings > Networking > Generate Domain, lalu isi `APP_URL` dengan domain itu.

Hosting lain (VPS/cPanel): document root arahkan ke `public/`, jalankan perintah di bagian Deploy pada README.

## Yang diubah saat integrasi
Penggabungan:
- 4 branch digabung dengan riwayat commit tetap ada, konflik diselesaikan manual
- Login/register/profil/notifikasi/bantuan mengikuti `feature/auth-traveler`
- Katalog dan profil guide mengikuti `feature/guide-catalog`
- Booking dan pembayaran mengikuti `feature/booking-payment`

Bug yang diperbaiki:
- Profil guide menimpa data database dengan data contoh di browser
- Script profil guide versi database ada di `resources/js/` sehingga tidak pernah dimuat
- Nama akun di navbar tertimpa "Raditya Pratama"
- Pencarian dari beranda dan footer (`?dest=`) diabaikan katalog
- Tanggal pencarian di beranda terkunci di 2026-12-12
- Favorit hanya tersimpan di browser, jumlah di Profil tetap 0
- Controller ulasan belum punya route dan form
- `content-hash` di `composer.lock` tidak cocok dengan `composer.json`

Persiapan deploy:
- Akun demo/admin hanya dibuat di lokal
- Percayai proxy HTTPS hosting (`bootstrap/app.php`)
- `.gitignore` dilengkapi, `.phpunit.result.cache` dikeluarkan dari Git

Dihapus:
- Dashboard Guide dan Admin (memang dihapus di `feature/auth-traveler`); login hanya Traveler
- `TempGuideStubSeeder` (pengganti sementara `GuideSeeder`, sesuai catatan di kodenya)

## Batasan
- Pembayaran adalah simulasi, bukan uang sungguhan
- Chat pemandu simulasi di browser
- Galeri, sertifikasi, bahasa, spesialisasi guide masih data contoh (belum ada tabelnya)
- Login Google dan lupa password belum ada
- Deploy ke Railway belum saya uji langsung
