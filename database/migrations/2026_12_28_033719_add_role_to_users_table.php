<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menjalankan perubahan struktur tabel users.
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Menambahkan kolom role untuk membedakan hak akses pengguna.
            $table->string('role', 20)->default('viewer')->after('password');
        });
    }

    // Mengembalikan struktur tabel seperti sebelumnya.
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // Menghapus kolom role jika migration dibatalkan.
            $table->dropColumn('role');
        });
    }
};