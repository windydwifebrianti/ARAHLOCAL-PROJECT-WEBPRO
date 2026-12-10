<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            // Akun traveler
            $table->foreignId('traveler_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Akun guide
            $table->foreignId('guide_user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Percakapan dapat dikaitkan dengan booking
            $table->foreignId('booking_id')
                ->nullable()
                ->constrained('bookings')
                ->nullOnDelete();

            $table->timestamps();

            // Mempermudah pencarian percakapan antar pengguna
            $table->index([
                'traveler_user_id',
                'guide_user_id'
            ]);

            $table->index('booking_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};