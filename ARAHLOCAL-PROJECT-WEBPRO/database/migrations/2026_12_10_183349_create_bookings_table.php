<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->string('booking_code')->unique();

            $table->foreignId('traveler_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('guide_id')
                ->constrained('guide_profiles')
                ->restrictOnDelete();

            $table->dateTime('starts_at');
            $table->dateTime('ends_at');

            $table->unsignedTinyInteger('guests')->default(1);

            $table->decimal('hourly_rate_snapshot', 12, 2);
            $table->decimal('service_fee_amount', 12, 2)->default(0);
            $table->decimal('transport_fee_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);

            $table->string('currency', 3)->default('IDR');

            $table->string('status', 30)->default('pending');
            $table->string('payment_status', 30)->default('unpaid');

            $table->string('meeting_point')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['guide_id', 'starts_at', 'ends_at']);
            $table->index(['traveler_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};