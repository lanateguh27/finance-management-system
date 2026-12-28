<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel categories untuk menyimpan kategori transaksi.
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {

            $table->id();

            // Nama kategori, misalnya Gaji atau Operasional.
            $table->string('name');

            // Jenis kategori: income atau expense.
            $table->enum('type', ['income', 'expense']);

            // Keterangan tambahan kategori.
            $table->text('description')->nullable();

            // Mencatat waktu pembuatan dan perubahan data.
            $table->timestamps();

            // Mencegah nama kategori yang sama pada jenis yang sama.
            $table->unique(['name', 'type']);
        });
    }

    // Menghapus tabel categories ketika migration dibatalkan.
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};