<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel transactions untuk mencatat pemasukan dan pengeluaran.
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {

            $table->id();

            // Menghubungkan transaksi dengan pengguna yang mencatatnya.
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Menghubungkan transaksi dengan kategori.
            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            // Menentukan apakah transaksi pemasukan atau pengeluaran.
            $table->enum('type', ['income', 'expense']);

            // Menyimpan nominal transaksi dengan presisi dua angka desimal.
            $table->decimal('amount', 15, 2);

            // Menyimpan tanggal transaksi.
            $table->date('transaction_date');

            // Keterangan transaksi bersifat opsional.
            $table->text('description')->nullable();

            $table->timestamps();

            // Mempercepat pencarian transaksi berdasarkan tanggal dan jenis.
            $table->index(['transaction_date', 'type']);
        });
    }

    // Menghapus tabel transactions ketika migration dibatalkan.
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};