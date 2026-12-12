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
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();

            // Percakapan tempat pesan dikirim
            $table->foreignId('conversation_id')
                ->constrained('conversations')
                ->cascadeOnDelete();

            // Pengguna yang mengirim pesan
            $table->foreignId('sender_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Isi pesan
            $table->text('message_body');

            // Waktu pesan dibaca penerima
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            // Mempermudah pengambilan pesan berdasarkan urutan waktu
            $table->index([
                'conversation_id',
                'created_at'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};