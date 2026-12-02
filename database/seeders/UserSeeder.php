<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void

    {
    User::updateOrCreate(
    ['email' => 'admin@perpustakaan.com'], // patokan pengecekan
    [
        'name' => 'Admin Perpustakaan',
        'password' => Hash::make('password123'),
        'role' => 'admin',
    ]
);

User::updateOrCreate(
    ['email' => 'petugas@perpustakaan.com'],
    [
        'name' => 'Petugas Perpustakaan',
        'password' => Hash::make('password123'),
        'role' => 'petugas',
    ]
);
}
}