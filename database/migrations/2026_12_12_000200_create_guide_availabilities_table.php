<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('guide_availabilities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guide_id')
                ->constrained('guide_profiles')
                ->cascadeOnDelete();

            // 0 = Minggu, 1 = Senin, ... 6 = Sabtu (sama dengan Carbon::dayOfWeek).
            $table->unsignedTinyInteger('day_of_week');

            // Jam layanan dalam zona waktu LOKAL guide (WIB/WITA/WIT).
            $table->time('start_time');
            $table->time('end_time');

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['guide_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_availabilities');
    }
};
