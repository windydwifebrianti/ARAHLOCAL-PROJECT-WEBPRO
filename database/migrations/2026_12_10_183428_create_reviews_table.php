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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Guide yang mendapatkan ulasan
            $table->foreignId('guide_id')
                ->constrained('guide_profiles')
                ->restrictOnDelete();

            // Traveler yang memberikan ulasan
            // Nullable untuk mempertahankan ulasan jika akun dianonimkan
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Booking terkait ulasan
            $table->foreignId('booking_id')
                ->nullable()
                ->constrained('bookings')
                ->nullOnDelete();

            $table->string('reviewer_name', 120);
            $table->string('reviewer_location', 120)->nullable();
            $table->string('tour_title', 180)->nullable();

            // Rating 1 sampai 5
            $table->unsignedTinyInteger('rating');

            $table->text('review_text');

            $table->date('traveled_at')->nullable();

            // Tanggapan dari guide
            $table->text('guide_response')->nullable();
            $table->dateTime('guide_response_at')->nullable();

            // Penanda data contoh dari frontend
            $table->boolean('is_seeded_sample')->default(false);

            $table->string('moderation_status', 30)
                ->default('published');

            $table->timestamps();

            // Satu booking hanya boleh memiliki satu ulasan
            $table->unique('booking_id');

            $table->index([
                'guide_id',
                'moderation_status',
                'created_at'
            ]);

            $table->index([
                'user_id',
                'created_at'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};