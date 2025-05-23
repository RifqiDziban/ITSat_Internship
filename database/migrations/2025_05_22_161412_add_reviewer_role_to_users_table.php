<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mengubah kolom 'role' di tabel 'users' untuk menambah nilai 'reviewer'
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'user', 'reviewer'])->default('user')->change();
        });
    }

    public function down(): void
    {
        // Mengembalikan kolom 'role' ke nilai semula
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'user'])->default('user')->change();
        });
    }
};
