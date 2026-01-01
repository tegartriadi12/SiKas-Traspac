<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Transaction;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;

class WargaDashboardController extends Controller
{
    public function index()
{
    // Ringkasan keuangan desa (hanya approved)
    $totalIncome = Transaction::where('type', 'in')
        ->where('status', 'approved')
        ->sum('amount');

    $totalExpense = Transaction::where('type', 'out')
        ->where('status', 'approved')
        ->sum('amount');

    $saldo = $totalIncome - $totalExpense;

    // JUMLAH TRANSAKSI BULAN INI (APPROVED)
    $transactionCountThisMonth = Transaction::where('status', 'approved')
        ->whereMonth('date', now()->month)
        ->whereYear('date', now()->year)
        ->count();

    // Pengumuman publik
    $announcements = Announcement::whereNotNull('published_at')
        ->latest('published_at')
        ->take(5)
        ->get();

    return view('warga.dashboard', compact(
        'totalIncome',
        'totalExpense',
        'saldo',
        'transactionCountThisMonth',
        'announcements'
    ));
}


    public function transactions(Request $request)
    {
        $query = Transaction::where('status', 'approved')
            ->with('category')
            ->latest('date');

        // Filter per bulan
        if ($request->filled('month')) {
            $query->whereMonth('date', substr($request->month, 5, 2))
                  ->whereYear('date', substr($request->month, 0, 4));
        }

        $transactions = $query->paginate(15);

        return view('warga.transactions', compact('transactions'));
    }

    // public function showTransaction(Transaction $transaction)
    // {
    //     // Hanya boleh lihat transaksi approved
    //     if ($transaction->status !== 'approved') {
    //         abort(404);
    //     }

    //     $transaction->load('category');

    //     return view('warga.transactions.show', compact('transaction'));
    // }

    public function downloadPdf(Request $request)
    {
        $query = Transaction::where('status', 'approved')
            ->with('category')
            ->latest('date');

        // Filter periode
        if ($request->filled('period')) {
            [$year, $month] = explode('-', $request->period);

            $query->whereYear('date', $year)
                ->whereMonth('date', $month);

            $periode = Carbon::createFromDate($year, $month)
                ->translatedFormat('F Y');
        } else {
            $periode = 'Seluruh Waktu';
        }

        // DATA UTAMA
        $reports = $query->get();

        // TOTAL
        $totalMasuk  = $reports->where('type', 'in')->sum('amount');
        $totalKeluar = $reports->where('type', 'out')->sum('amount');
        $saldo       = $totalMasuk - $totalKeluar;

        $pdf = Pdf::loadView('warga.reports.pdf', compact(
            'reports',
            'periode',
            'totalMasuk',
            'totalKeluar',
            'saldo'
        ));

        return $pdf->download(
            'Laporan_Keuangan_Desa_' . str_replace(' ', '_', $periode) . '.pdf'
        );
    }
}
