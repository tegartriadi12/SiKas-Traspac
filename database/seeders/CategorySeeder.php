<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categories = [
            //  PEMASUKAN
            [
                'name' => 'Dana Desa',
                'description' => 'Dana transfer dari pemerintah pusat ke desa.',
            ],
            [
                'name' => 'Alokasi Dana Desa (ADD)',
                'description' => 'Dana dari APBD kabupaten/kota.',
            ],
            [
                'name' => 'Pendapatan Asli Desa',
                'description' => 'Pendapatan dari usaha dan aset desa.',
            ],
            [
                'name' => 'Bantuan Pemerintah',
                'description' => 'Bantuan keuangan dari pemerintah pusat atau daerah.',
            ],
            [
                'name' => 'Donasi / Sumbangan',
                'description' => 'Sumbangan dari masyarakat atau pihak ketiga.',
            ],

            //  PENGELUARAN
            [
                'name' => 'Belanja Operasional',
                'description' => 'Pengeluaran rutin operasional desa.',
            ],
            [
                'name' => 'Belanja Pembangunan',
                'description' => 'Pengeluaran untuk pembangunan infrastruktur.',
            ],
            [
                'name' => 'Belanja Sosial',
                'description' => 'Bantuan sosial untuk warga.',
            ],
            [
                'name' => 'Belanja Administrasi',
                'description' => 'ATK, dokumentasi, dan administrasi kantor.',
            ],
            [
                'name' => 'Pemeliharaan Aset',
                'description' => 'Biaya perawatan fasilitas dan aset desa.',
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['name' => $category['name']],
                [
                    'slug' => Str::slug($category['name']),
                    'description' => $category['description'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
