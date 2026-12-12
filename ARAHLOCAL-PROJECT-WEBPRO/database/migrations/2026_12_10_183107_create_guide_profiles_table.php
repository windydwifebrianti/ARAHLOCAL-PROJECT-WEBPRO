<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('guide_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('display_name', 120);
            $table->string('slug', 150)->unique();
            $table->string('headline', 180);

            $table->string('main_province', 120);
            $table->string('main_city', 120);
            $table->string('region_label', 180);

            $table->string('gender', 30)->default('prefer_not_to_say');

            $table->text('short_bio')->nullable();
            $table->text('overview')->nullable();
            $table->text('about_text')->nullable();

            $table->unsignedSmallInteger('experience_years')->default(0);

            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->string('currency', 3)->default('IDR');

            $table->string('verification_status', 30)
                ->default('pending');

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_profiles');
    }
};