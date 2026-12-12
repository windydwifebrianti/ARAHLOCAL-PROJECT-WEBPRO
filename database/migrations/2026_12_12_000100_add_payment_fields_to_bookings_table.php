<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Tabel `bookings` SUDAH dibuat di migration 2026_12_10_183349.
 * Karena itu migration ini hanya MENAMBAH kolom (tidak membuat tabel baru),
 * sesuai kesepakatan: jangan membuat migration dengan nama tabel yang sudah ada.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Durasi tur dalam jam (dipakai untuk menghitung ulang & menampilkan).
            $table->unsignedTinyInteger('duration_hours')->default(1);

            // Honorarium guide = hourly_rate_snapshot x duration_hours.
            $table->decimal('subtotal_amount', 12, 2)->default(0);

            // Apakah traveler menambah layanan mobil (transport_fee_amount > 0).
            $table->boolean('includes_transport')->default(false);

            // Batas waktu pembayaran. Slot ditahan sampai waktu ini.
            $table->dateTime('expires_at')->nullable();

            // Jejak waktu perubahan status.
            $table->dateTime('confirmed_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();

            // Siapa yang membatalkan: traveler | system.
            $table->string('cancelled_by', 20)->nullable();
            $table->string('cancellation_reason', 255)->nullable();

            $table->index(['status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['status', 'expires_at']);

            $table->dropColumn([
                'duration_hours',
                'subtotal_amount',
                'includes_transport',
                'expires_at',
                'confirmed_at',
                'completed_at',
                'cancelled_at',
                'cancelled_by',
                'cancellation_reason',
            ]);
        });
    }
};
