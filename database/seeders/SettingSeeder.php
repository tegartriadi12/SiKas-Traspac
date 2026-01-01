<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah sudah ada data, kalau sudah ada skip biar tidak duplikat
        if (DB::table('settings')->count() > 0) {
            return;
        }

        $logoPath = null;

        // Contoh kalau mau copy logo default
        // if (!Storage::exists('logos/logo-default.png')) {
        //     Storage::put('logos/logo-default.png', file_get_contents(public_path('images/logo-default.png')));
        // }
        // $logoPath = 'logos/logo-default.png';

        DB::table('settings')->insert([
            'app_name'       => 'Sistem Informasi Desa',
            'tagline'        => 'Melayani Dengan Hati',
            'village_name'   => 'Nama Desa Dani',
            'district'       => 'Kecamatan Karanganyar',
            'phone'          => '085123456789',
            'address'        => 'Jl. Alternatif Matesih, Gagan, Gantiwarno, RT 03 RW 07, Kode Pos 57716',
            'logo'           => $logoPath, // null kalau belum ada logo
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);
    }
}
