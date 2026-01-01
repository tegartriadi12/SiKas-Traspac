<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class PetugasDashboardController extends Controller
{
    /**
     * Menampilkan Dashboard Petugas
     */
    public function index()
    {
        $userId = auth()->id();

        // Ringkasan statistik transaksi milik petugas sendiri
        $summary = [
            // Total pendapatan yang sudah disetujui (seluruh waktu)
            'total_income' => Transaction::where('user_id', $userId)
                ->where('type', 'in')
                ->where('status', 'approved')
                ->sum('amount'),

            // Total belanja yang sudah disetujui (seluruh waktu)
            'total_expense' => Transaction::where('user_id', $userId)
                ->where('type', 'out')
                ->where('status', 'approved')
                ->sum('amount'),

            // Jumlah transaksi yang masih menunggu persetujuan admin
            'pending_count' => Transaction::where('user_id', $userId)
                ->where('status', 'pending')
                ->count(),

            // Pendapatan yang sudah disetujui di bulan berjalan
            'this_month_income' => Transaction::where('user_id', $userId)
                ->where('type', 'in')
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('status', 'approved')
                ->sum('amount'),
        ];

        // 10 transaksi terakhir milik petugas (untuk ditampilkan di aktivitas terkini & tabel riwayat)
        $recentTransactions = Transaction::with('category')
            ->where('user_id', $userId)
            ->latest('date')
            ->latest('created_at')
            ->take(10)
            ->get();

        // Kirim data ke view dashboard petugas
        return view('petugas.dashboard', compact('summary', 'recentTransactions'));
    }
}
