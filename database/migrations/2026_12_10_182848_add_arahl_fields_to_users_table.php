<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)
                ->default('traveler')->index();

            $table->string('account_status', 30)
                ->default('active')->index();

            $table->string('phone', 30)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('origin_city', 120)->nullable();
            $table->text('bio')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['account_status']);

            $table->dropColumn([
                'role',
                'account_status',
                'phone',
                'birth_date',
                'origin_city',
                'bio',
            ]);
        });
    }
};