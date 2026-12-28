<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\Category;
use App\Models\User;

class TransactionSeeder extends Seeder
{
    // Membuat beberapa transaksi contoh untuk dashboard.
    public function run(): void
    {
        // Mengambil akun Admin untuk pencatatan transaksi contoh.
        $admin = User::where('role', 'admin')->firstOrFail();

        $transactions = [
            [
                'category' => 'Gaji',
                'type' => 'income',
                'amount' => 10000000,
                'date' => '2026-12-01',
                'description' => 'Pemasukan gaji.',
            ],
            [
                'category' => 'Penjualan',
                'type' => 'income',
                'amount' => 3000000,
                'date' => '2026-12-05',
                'description' => 'Pemasukan penjualan.',
            ],
            [
                'category' => 'Operasional',
                'type' => 'expense',
                'amount' => 2000000,
                'date' => '2026-12-10',
                'description' => 'Biaya operasional.',
            ],
            [
                'category' => 'Transportasi',
                'type' => 'expense',
                'amount' => 500000,
                'date' => '2026-12-15',
                'description' => 'Biaya transportasi.',
            ],
        ];

        // Memasukkan transaksi beserta relasi kategori dan pengguna.
        foreach ($transactions as $item) {

            $category = Category::where('name', $item['category'])
                ->where('type', $item['type'])
                ->firstOrFail();

            Transaction::firstOrCreate(
                [
                    'user_id' => $admin->id,
                    'category_id' => $category->id,
                    'description' => $item['description'],
                    'transaction_date' => $item['date'],
                ],
                [
                    'type' => $item['type'],
                    'amount' => $item['amount'],
                ]
            );
        }
    }
}