<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    // Membuat tiga akun pengguna dengan role berbeda.
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator',
                'email' => 'admin@finance.com',
                'password' => 'password123',
                'role' => 'admin',
            ],
            [
                'name' => 'Finance Staff',
                'email' => 'finance@finance.com',
                'password' => 'password123',
                'role' => 'finance',
            ],
            [
                'name' => 'Viewer User',
                'email' => 'viewer@finance.com',
                'password' => 'password123',
                'role' => 'viewer',
            ],
        ];

        // Memasukkan setiap akun ke tabel users.
        foreach ($users as $user) {

            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make($user['password']),
                    'role' => $user['role'],
                ]
            );
        }
    }
}