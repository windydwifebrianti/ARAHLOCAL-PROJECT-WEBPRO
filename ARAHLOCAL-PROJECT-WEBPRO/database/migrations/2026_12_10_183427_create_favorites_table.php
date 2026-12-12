<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();

            // Traveler yang menyimpan guide
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Guide yang ditambahkan ke favorit
            $table->foreignId('guide_id')
                ->constrained('guide_profiles')
                ->cascadeOnDelete();

            $table->timestamps();

            // Satu traveler tidak boleh menyimpan guide yang sama dua kali
            $table->unique(['user_id', 'guide_id']);

            $table->index('guide_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};