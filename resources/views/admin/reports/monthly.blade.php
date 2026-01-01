@extends('layouts.main')

@section('title', 'Laporan Bulanan')

@section('content')
<div class="col-span-12 mt-8">
    <div class="intro-y flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Laporan Bulanan</h2>
            <div class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                {{ $months[$month] ?? 'Bulan' }} {{ $year }}
            </div>
        </div>

        <!-- Filter Bulan & Tahun + Tombol PDF -->
        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('admin.reports.monthly') }}" method="GET" class="flex gap-3">
                <select name="month"
                    class="input border rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary transition"
                    onchange="this.form.submit()">
                    @foreach($months as $val => $name)
                    <option value="{{ $val }}" {{ $month == $val ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                    @endforeach
                </select>

                <select name="year"
                    class="input border rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/30 focus:border-primary transition"
                    onchange="this.form.submit()">
                    @foreach($years as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                    @endforeach
                </select>
            </form>

            <!-- Tombol Ekspor PDF -->
            <a href="{{ route('admin.reports.monthly.pdf', ['year' => $year, 'month' => $month]) }}"
                class="inline-flex items-center gap-2.5 px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-0.5">
                <i data-feather="file-text" class="w-5 h-5"></i>
                Ekspor PDF
            </a>
        </div>
    </div>

    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-12 gap-6 mt-6">
        <!-- Total Pemasukan -->
        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-6 rounded-2xl shadow-lg zoom-in">
                <div class="flex items-center justify-between mb-4">
                    <i data-feather="arrow-down-circle" class="w-12 h-12 text-theme-9 opacity-80"></i>
                    <span class="text-xs text-slate-500">Bulan ini</span>
                </div>
                <div class="text-3xl font-bold text-slate-900 dark:text-white">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </div>
                <div class="text-base text-slate-600 dark:text-slate-400 mt-2">Total Pemasukan</div>
            </div>
        </div>

        <!-- Total Pengeluaran -->
        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-6 rounded-2xl shadow-lg zoom-in">
                <div class="flex items-center justify-between mb-4">
                    <i data-feather="arrow-up-circle" class="w-12 h-12 text-theme-6 opacity-80"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 dark:text-white">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </div>
                <div class="text-base text-slate-600 dark:text-slate-400 mt-2">Total Pengeluaran</div>
            </div>
        </div>

        <!-- Saldo Akhir -->
        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-6 rounded-2xl shadow-lg zoom-in">
                <div class="flex items-center justify-between mb-4">
                    <i data-feather="dollar-sign" class="w-12 h-12 text-theme-1 opacity-80"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 dark:text-white">
                    Rp {{ number_format($balance, 0, ',', '.') }}
                </div>
                <div class="text-base text-slate-600 dark:text-slate-400 mt-2">Saldo Akhir Bulan</div>
            </div>
        </div>

        <!-- Realisasi -->
        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-6 rounded-2xl shadow-lg zoom-in">
                <div class="flex items-center justify-between mb-4">
                    <i data-feather="activity" class="w-12 h-12 text-theme-12 opacity-80"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 dark:text-white">
                    {{ $realizationPercentage }}%
                </div>
                <div class="text-base text-slate-600 dark:text-slate-400 mt-2">Realisasi Belanja</div>
            </div>
        </div>
    </div>

    <!-- Daftar Transaksi Bulanan -->
    <div class="intro-y box rounded-2xl mt-8 overflow-hidden shadow-lg">
        <div
            class="flex items-center justify-between p-6 border-b border-slate-200 dark:border-darkmode-400 bg-slate-50 dark:bg-darkmode-700">
            <h3 class="text-lg font-semibold">Daftar Transaksi Bulanan</h3>
            <span class="text-sm text-slate-600 dark:text-slate-400">
                {{ $transactions->count() }} transaksi
            </span>
        </div>

        <div class="p-6">
            <div class="space-y-4">
                @forelse($transactions as $trx)
                <div
                    class="flex items-center justify-between py-4 border-b border-slate-100 dark:border-darkmode-600 last:border-0 hover:bg-slate-50 dark:hover:bg-darkmode-700/30 transition rounded-lg px-4 -mx-4">
                    <div class="flex items-center gap-4">
                        @if($trx->type == 'in')
                        <i data-feather="arrow-down-circle" class="w-6 h-6 text-theme-9"></i>
                        @else
                        <i data-feather="arrow-up-circle" class="w-6 h-6 text-theme-6"></i>
                        @endif

                        <div>
                            <div class="font-semibold text-slate-900 dark:text-white">
                                {{ $trx->code ?? 'TRX-' . $trx->id }}
                            </div>
                            <div class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                                {{ $trx->category?->name ?? 'Kategori Umum' }} •
                                {{ $trx->date->format('d') }} {{ $months[$trx->date->month] ?? 'Bulan' }}
                                {{ $trx->date->year }}
                                @if($trx->user)
                                <span class="text-slate-500">• Oleh {{ $trx->user->name }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="text-right">
                        <div class="text-xl font-bold {{ $trx->type == 'in' ? 'text-theme-9' : 'text-theme-6' }}">
                            {{ $trx->type == 'in' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-16">
                    <i data-feather="inbox" class="w-20 h-20 text-slate-300 dark:text-slate-600 mx-auto mb-4"></i>
                    <p class="text-lg text-slate-500 dark:text-slate-400 font-medium">
                        Tidak ada transaksi pada bulan ini
                    </p>
                    <p class="text-sm text-slate-400 mt-2">
                        Semua transaksi yang telah disetujui akan muncul di sini.
                    </p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
