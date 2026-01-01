<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            return;
        }

        // Ambil kategori yang relevan
        $categories = Category::whereIn('name', [
            'Dana Desa',
            'Alokasi Dana Desa (ADD)',
            'Pendapatan Asli Desa',
            'Bantuan Pemerintah',
            'Belanja Operasional',
            'Belanja Pembangunan',
            'Belanja Administrasi',
        ])->get()->keyBy('name');

        if ($categories->count() < 5) {
            return;
        }

        $transactions = [
            //  PEMASUKAN
            [
                'date' => now()->subMonths(3),
                'type' => 'in',
                'source' => 'Transfer Dana Desa Tahap I',
                'category' => 'Dana Desa',
                'amount' => 150000000,
                'description' => 'Dana Desa tahap pertama tahun berjalan',
                'status' => 'approved',
            ],
            [
                'date' => now()->subMonths(2),
                'type' => 'in',
                'source' => 'ADD Kabupaten',
                'category' => 'Alokasi Dana Desa (ADD)',
                'amount' => 85000000,
                'description' => 'Pencairan ADD semester I',
                'status' => 'approved',
            ],
            [
                'date' => now()->subMonth(),
                'type' => 'in',
                'source' => 'Bantuan Provinsi',
                'category' => 'Bantuan Pemerintah',
                'amount' => 50000000,
                'description' => 'Bantuan keuangan dari provinsi',
                'status' => 'approved',
            ],

            // PENGELUARAN
            [
                'date' => now()->subWeeks(3),
                'type' => 'out',
                'category' => 'Belanja Operasional',
                'amount' => 7500000,
                'description' => 'Pembelian ATK dan kebutuhan kantor',
                'status' => 'approved',
            ],
            [
                'date' => now()->subWeeks(2),
                'type' => 'out',
                'category' => 'Belanja Administrasi',
                'amount' => 3500000,
                'description' => 'Biaya administrasi dan dokumentasi',
                'status' => 'approved',
            ],
            [
                'date' => now()->subWeek(),
                'type' => 'out',
                'category' => 'Belanja Pembangunan',
                'amount' => 42000000,
                'description' => 'Pembangunan jalan lingkungan RT 03',
                'status' => 'pending',
            ],
        ];

        foreach ($transactions as $trx) {
            Transaction::create([
                'date' => $trx['date'],
                'type' => $trx['type'],
                'source' => $trx['type'] === 'in' ? $trx['source'] : null,
                'category_id' => $categories[$trx['category']]->id,
                'amount' => $trx['amount'],
                'description' => $trx['description'],
                'status' => $trx['status'],
                'user_id' => $user->id,
            ]);
        }
    }
}
