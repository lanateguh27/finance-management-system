<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    // Membuat kategori awal pemasukan dan pengeluaran.
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Gaji',
                'type' => 'income',
                'description' => 'Pemasukan dari gaji.',
            ],
            [
                'name' => 'Penjualan',
                'type' => 'income',
                'description' => 'Pemasukan dari penjualan.',
            ],
            [
                'name' => 'Operasional',
                'type' => 'expense',
                'description' => 'Pengeluaran operasional.',
            ],
            [
                'name' => 'Transportasi',
                'type' => 'expense',
                'description' => 'Pengeluaran transportasi.',
            ],
            [
                'name' => 'Konsumsi',
                'type' => 'expense',
                'description' => 'Pengeluaran konsumsi.',
            ],
        ];

        // Memasukkan kategori berdasarkan nama dan jenisnya.
        foreach ($categories as $category) {
            Category::updateOrCreate(
                [
                    'name' => $category['name'],
                    'type' => $category['type'],
                ],
                [
                    'description' => $category['description'],
                ]
            );
        }
    }
}