<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel support_tickets.
     */
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {

            $table->id();

            // Traveler yang mengirim laporan.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Kategori laporan.
            $table->string('category', 60);

            // Judul atau subjek laporan.
            $table->string('subject', 150);

            // Isi laporan pengguna.
            $table->text('description');

            // Status laporan.
            $table->string('status', 30)
                ->default('submitted');

            $table->timestamps();

            // Index untuk pencarian laporan.
            $table->index([
                'user_id',
                'status'
            ]);

            $table->index('created_at');

        });
    }

    /**
     * Menghapus tabel support_tickets.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_tickets');
    }
};
