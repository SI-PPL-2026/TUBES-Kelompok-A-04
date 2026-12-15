<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['username_pengguna' => 'superadmin'],
            [
                'nama_pengguna' => 'Administrator Perpustakaan',
                'password_pengguna' => Hash::make('password123'),
                'role_pengguna' => 'Superadmin',
            ]
        );

        Pengguna::updateOrCreate(
            ['username_pengguna' => 'penjaga'],
            [
                'nama_pengguna' => 'Petugas / Penjaga Perpustakaan',
                'password_pengguna' => Hash::make('password123'),
                'role_pengguna' => 'Penjaga',
            ]
        );
    }
}