<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $year = now()->year;

        // Ringkasan
        $totalIncome = Transaction::where([
            ['type', 'in'],
            ['status', 'approved']
        ])->sum('amount');

        $totalExpense = Transaction::where([
            ['type', 'out'],
            ['status', 'approved']
        ])->sum('amount');

        $saldoKas = $totalIncome - $totalExpense;

        $totalTransactions = Transaction::count();
        $pendingTransactions = Transaction::where('status', 'pending')->count();

        // GRAFIK
        $monthlyIncome = array_fill(0, 12, 0);
        $monthlyExpense = array_fill(0, 12, 0);

        $monthlyData = Transaction::select(
                DB::raw('MONTH(date) as month'),
                DB::raw('SUM(CASE WHEN type = "in" THEN amount ELSE 0 END) as income'),
                DB::raw('SUM(CASE WHEN type = "out" THEN amount ELSE 0 END) as expense')
            )
            ->whereYear('date', $year)
            ->where('status', 'approved')
            ->groupBy(DB::raw('MONTH(date)'))
            ->orderBy('month')
            ->get();

        foreach ($monthlyData as $row) {
            $index = $row->month - 1;
            $monthlyIncome[$index] = (int) $row->income;
            $monthlyExpense[$index] = (int) $row->expense;
        }

        // Recent Pending
        $recentPending = Transaction::where('status', 'pending')
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalIncome',
            'totalExpense',
            'saldoKas',
            'totalTransactions',
            'pendingTransactions',
            'monthlyIncome',
            'monthlyExpense',
            'recentPending'
        ));
    }
}
