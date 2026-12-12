<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('guide_schedule_exceptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('guide_id')
                ->constrained('guide_profiles')
                ->cascadeOnDelete();

            // Tanggal LOKAL guide yang dikecualikan.
            $table->date('exception_date');

            // false = diblokir (libur/ada acara), true = jam layanan tambahan.
            $table->boolean('is_available')->default(false);

            // NULL pada kedua kolom jam = berlaku seharian.
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            $table->string('reason', 180)->nullable();

            $table->timestamps();

            $table->index(['guide_id', 'exception_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_schedule_exceptions');
    }
};
