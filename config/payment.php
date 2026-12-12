<?php

/*
|--------------------------------------------------------------------------
| ARAHLOCAL — Konfigurasi Pembayaran (milik Azma)
|--------------------------------------------------------------------------
| driver "simulator" = gateway tiruan untuk demo tugas besar.
| Arsitekturnya sengaja meniru gateway sungguhan (charge -> webhook bertanda
| tangan -> status), sehingga bisa diganti Midtrans/Xendit tanpa mengubah
| controller maupun halaman checkout.
*/

return [

    'driver' => env('PAYMENT_DRIVER', 'simulator'),

    // Kunci rahasia untuk menandatangani/memverifikasi notifikasi (webhook).
    // WAJIB diganti di .env untuk lingkungan selain lokal.
    'server_key' => env('PAYMENT_SERVER_KEY', 'arahlocal-dev-server-key-ganti-di-env'),

    // Tombol "Simulasikan bayar" hanya boleh aktif di luar production.
    'simulator_enabled' => (bool) env(
        'PAYMENT_SIMULATOR_ENABLED',
        env('APP_ENV', 'production') !== 'production'
    ),

    'methods' => [
        'qris' => [
            'label'       => 'QRIS / GoPay / OVO / Dana',
            'description' => 'Verifikasi instan untuk wisatawan domestik',
            'type'        => 'qr',
        ],
        'virtual_account' => [
            'label'       => 'Virtual Account BCA / Mandiri / BNI',
            'description' => 'Transfer bank lokal tanpa biaya tambahan',
            'type'        => 'va',
        ],
        'credit_card' => [
            'label'       => 'Visa / Mastercard / Internasional',
            'description' => 'Mendukung wisatawan mancanegara',
            'type'        => 'card',
        ],
    ],
];
