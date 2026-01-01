<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReportController extends Controller
{
    /**
     * Laporan Bulanan
     */
    public function monthly(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);
        $month = $request->input('month', Carbon::now()->month);

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // Ambil transaksi yang sudah disetujui
        $transactions = Transaction::whereBetween('date', [$startDate, $endDate])
            ->where('status', 'approved')
            ->with(['category', 'user'])
            ->orderBy('date', 'desc')
            ->get();

        // Hitung ringkasan
        $totalIncome = $transactions->where('type', 'in')->sum('amount');
        $totalExpense = $transactions->where('type', 'out')->sum('amount');
        $balance = $totalIncome - $totalExpense;
        $realizationPercentage = $totalIncome > 0
            ? round(($totalExpense / $totalIncome) * 100, 1)
            : 0;

        // Nama bulan dalam bahasa Indonesia
        $months = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $years = range(Carbon::now()->year - 5, Carbon::now()->year + 1);

        return view('admin.reports.monthly', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'realizationPercentage',
            'year',
            'month',
            'months',
            'years',
            'startDate',
            'endDate'
        ));
    }

    /**
     * Laporan Tahunan
     */
    public function yearly(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);

        // Total pendapatan & belanja tahun ini
        $income = Transaction::whereYear('date', $year)
            ->where('type', 'in')
            ->where('status', 'approved')
            ->sum('amount');

        $expense = Transaction::whereYear('date', $year)
            ->where('type', 'out')
            ->where('status', 'approved')
            ->sum('amount');

        $silpa = $income - $expense; // Sisa Lebih Pembiayaan Anggaran

        // Data per bulan untuk grafik
        $monthlyData = Transaction::selectRaw("
                MONTH(date) as month,
                SUM(CASE WHEN type = 'in' THEN amount ELSE 0 END) as income,
                SUM(CASE WHEN type = 'out' THEN amount ELSE 0 END) as expense
            ")
            ->whereYear('date', $year)
            ->where('status', 'approved')
            ->groupByRaw('MONTH(date)')
            ->orderBy('month')
            ->get();

        // Tahun untuk dropdown
        $years = range($year - 5, $year + 1);

        return view('admin.reports.yearly', compact(
            'income',
            'expense',
            'silpa',
            'year',
            'monthlyData',
            'years'
        ));
    }

    /**
     * Halaman Ekspor Laporan
     */
    // public function export()
    // {
    //     $currentYear = Carbon::now()->year;
    //     $years = range($currentYear - 3, $currentYear);

    //     return view('admin.reports.export', compact('currentYear', 'years'));
    // }

    /**
     * Ekspor PDF Laporan Bulanan
     */
    public function exportMonthlyPdf(Request $request)
    {
        $request->validate([
            'year'  => 'required|integer',
            'month' => 'required|integer|between:1,12',
        ]);

        $year  = $request->year;
        $month = $request->month;

        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate   = $startDate->copy()->endOfMonth();

        $transactions = Transaction::whereBetween('date', [$startDate, $endDate])
            ->where('status', 'approved')
            ->with('category')
            ->orderBy('date', 'desc')
            ->get();

        $totalIncome = $transactions->where('type', 'in')->sum('amount');
        $totalExpense = $transactions->where('type', 'out')->sum('amount');
        $balance = $totalIncome - $totalExpense;
        $realizationPercentage = $totalIncome > 0
            ? round(($totalExpense / $totalIncome) * 100, 1)
            : 0;

        $setting = Setting::first();

        // Nama bulan Indonesia (manual)
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $monthName = $monthNames[$month];

        $pdf = Pdf::loadView('admin.reports.pdf.monthly', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'realizationPercentage',
            'year',
            'monthName',
            'setting'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("Laporan_Bulanan_{$monthName}_{$year}.pdf");
    }

    /**
     * Ekspor PDF Laporan Tahunan
     */
    public function exportYearlyPdf(Request $request)
    {
        $request->validate([
            'year' => 'required|integer',
        ]);

        $year = $request->year;

        $income = Transaction::whereYear('date', $year)
            ->where('type', 'in')
            ->where('status', 'approved')
            ->sum('amount');

        $expense = Transaction::whereYear('date', $year)
            ->where('type', 'out')
            ->where('status', 'approved')
            ->sum('amount');

        $silpa = $income - $expense;

        $monthlyData = Transaction::selectRaw("
                MONTH(date) as month,
                SUM(CASE WHEN type = 'in' THEN amount ELSE 0 END) as income,
                SUM(CASE WHEN type = 'out' THEN amount ELSE 0 END) as expense
            ")
            ->whereYear('date', $year)
            ->where('status', 'approved')
            ->groupByRaw('MONTH(date)')
            ->orderBy('month')
            ->get();

        $setting = Setting::first();

        $pdf = Pdf::loadView('admin.reports.pdf.yearly', compact(
            'income',
            'expense',
            'silpa',
            'year',
            'monthlyData',
            'setting'
        ))->setPaper('a4', 'landscape');

        return $pdf->download("Laporan_Tahunan_{$year}.pdf");
    }
}
