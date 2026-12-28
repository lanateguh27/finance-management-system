<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Membuat akun pengguna terlebih dahulu.
        $this->call(UserSeeder::class);

        // Membuat kategori transaksi.
        $this->call(CategorySeeder::class);

        // Membuat transaksi contoh setelah akun dan kategori tersedia.
        $this->call(TransactionSeeder::class);

    }
}
