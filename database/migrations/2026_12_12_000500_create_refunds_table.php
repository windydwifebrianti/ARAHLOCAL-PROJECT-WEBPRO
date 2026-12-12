<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();

            $table->string('refund_code', 40)->unique();

            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->restrictOnDelete();

            $table->foreignId('payment_id')
                ->constrained('payments')
                ->restrictOnDelete();

            $table->decimal('amount', 12, 2);

            // Persentase kebijakan yang dipakai saat pembatalan (0-100).
            $table->unsignedTinyInteger('percentage');

            $table->string('currency', 3)->default('IDR');

            // pending | processed | failed
            $table->string('status', 30)->default('pending')->index();

            $table->string('reason', 255)->nullable();
            $table->string('provider_reference', 100)->nullable();
            $table->dateTime('processed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
