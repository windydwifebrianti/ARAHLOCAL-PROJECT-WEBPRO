<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Dipakai sebagai order_id ke gateway.
            $table->string('payment_code', 40)->unique();

            // Data keuangan tidak boleh ikut terhapus bersama booking.
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->restrictOnDelete();

            $table->string('method', 30);
            $table->string('provider', 30)->default('simulator');
            $table->string('provider_reference', 100)->nullable();

            $table->decimal('amount', 12, 2);
            $table->decimal('refunded_amount', 12, 2)->default(0);
            $table->string('currency', 3)->default('IDR');

            // pending | paid | failed | expired | partially_refunded | refunded
            $table->string('status', 30)->default('pending')->index();

            // Instruksi bayar (QR / nomor VA) dan notifikasi terakhir gateway.
            $table->json('payment_instruction')->nullable();
            $table->json('gateway_payload')->nullable();

            $table->dateTime('paid_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->string('failure_reason', 255)->nullable();

            $table->timestamps();

            $table->index(['booking_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
