<?php

/*
|--------------------------------------------------------------------------
| ARAHLOCAL — Konfigurasi Booking (milik Azma)
|--------------------------------------------------------------------------
| Semua aturan bisnis booking dipusatkan di sini supaya mudah diubah
| tanpa menyentuh controller/service.
*/

return [

    // Biaya layanan platform (persen dari honorarium guide).
    'service_fee_percent' => (float) env('BOOKING_SERVICE_FEE_PERCENT', 5),

    // Biaya tambahan mobil AC + BBM (rupiah, per tur/hari).
    'transport_fee' => (int) env('BOOKING_TRANSPORT_FEE', 400000),

    // Batas durasi tur (jam) dan pilihan yang tampil di form.
    'min_duration_hours' => 1,
    'max_duration_hours' => 12,
    'duration_options'   => [2, 4, 6, 8],

    // Jumlah peserta maksimal per booking.
    'max_guests' => 6,

    // Booking minimal dibuat X jam sebelum tur, maksimal X hari ke depan.
    'min_lead_hours'   => (int) env('BOOKING_MIN_LEAD_HOURS', 6),
    'max_advance_days' => 180,

    // Kelipatan menit untuk jam mulai (60 = 07:00, 08:00, 09:00, ...).
    'slot_step_minutes' => 60,

    // Jeda antar-tur untuk guide yang sama (menit). 0 = tanpa jeda.
    'buffer_minutes' => 0,

    // Slot ditahan selama X menit sambil menunggu pembayaran.
    'hold_minutes' => (int) env('BOOKING_HOLD_MINUTES', 30),

    // Satu traveler maksimal punya X booking "menunggu pembayaran".
    'max_pending_per_traveler' => 3,

    // Jam layanan bawaan jika guide belum punya data di guide_availabilities.
    'default_hours' => ['start' => '07:00', 'end' => '20:00'],

    // Jumlah hari yang tampil di kalender checkout.
    'calendar_days' => 14,

    // Kurs perkiraan untuk tampilan USD saja (bukan untuk transaksi).
    'usd_rate' => 16000,

    // Kebijakan refund: urut dari jam terbesar. Di bawah aturan terakhir = 0%.
    'refund_rules' => [
        ['min_hours' => 48, 'percent' => 100],
        ['min_hours' => 24, 'percent' => 50],
    ],
];
