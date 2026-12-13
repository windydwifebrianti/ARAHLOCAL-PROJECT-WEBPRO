<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel user_notifications.
     */
    public function up(): void
    {
        Schema::create('user_notifications', function (Blueprint $table) {

            $table->id();

            // Pemilik notifikasi.
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Judul notifikasi.
            $table->string('title', 150);

            // Isi notifikasi.
            $table->text('message');

            // Jenis notifikasi.
            $table->string('type', 40)
                ->default('general');

            // URL tujuan ketika notifikasi diklik.
            $table->string('action_url', 255)
                ->nullable();

            // NULL berarti belum dibaca.
            $table->timestamp('read_at')
                ->nullable();

            $table->timestamps();

            // Index untuk pengambilan notifikasi pengguna.
            $table->index([
                'user_id',
                'read_at'
            ]);

            $table->index([
                'user_id',
                'created_at'
            ]);

        });
    }

    /**
     * Menghapus tabel user_notifications.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
    }
};
