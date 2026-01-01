<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin Desa
        User::create([
            'name' => 'Admin Desa',
            'email' => 'admin@desa.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Petugas Keuangan
        User::create([
            'name' => 'Petugas Keuangan',
            'email' => 'petugas@desa.id',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        // Warga
        User::create([
            'name' => 'Tegar',
            'email' => 'tegar@desa.id',
            'password' => Hash::make('password'),
            'role' => 'warga',
        ]);
    }
}
