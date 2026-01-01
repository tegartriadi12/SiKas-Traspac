@extends('layouts.main')

@section('title', 'Dashboard Petugas')

@section('content')
<div class="col-span-12 mt-8">
    <div class="intro-y flex items-center h-10">
        <h2 class="text-lg font-medium truncate mr-5">
            Ringkasan Keuangan
        </h2>
        <a href="{{ route('petugas.dashboard') }}" class="ml-auto flex items-center text-theme-1">
            <i data-feather="refresh-ccw" class="w-4 h-4 mr-3"></i> Reload Data
        </a>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">
        <!-- Total Pendapatan (Seluruh Waktu) -->
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i data-feather="arrow-down-circle" class="report-box__icon text-theme-9"></i>
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-theme-9 tooltip cursor-pointer"
                                title="Pendapatan keseluruhan">
                                Total <i data-feather="info" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold leading-8 mt-6">
                        Rp {{ number_format($summary['total_income'], 0, ',', '.') }}
                    </div>
                    <div class="text-base text-gray-600 mt-1">Total Pendapatan Disetujui</div>
                </div>
            </div>
        </div>

        <!-- Total Belanja (Seluruh Waktu) -->
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i data-feather="arrow-up-circle" class="report-box__icon text-theme-6"></i>
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-theme-9 tooltip cursor-pointer"
                                title="Pengeluaran keseluruhan">
                                Total <i data-feather="info" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold leading-8 mt-6">
                        Rp {{ number_format($summary['total_expense'], 0, ',', '.') }}
                    </div>
                    <div class="text-base text-gray-600 mt-1">Total Belanja Disetujui</div>
                </div>
            </div>
        </div>

        <!-- Pendapatan Bulan Ini -->
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i data-feather="trending-up" class="report-box__icon text-theme-10"></i>
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-theme-9 tooltip cursor-pointer"
                                title="Pendapatan bulan {{ now()->translatedFormat('F Y') }}">
                                Bulan Ini
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold leading-8 mt-6">
                        Rp {{ number_format($summary['this_month_income'], 0, ',', '.') }}
                    </div>
                    <div class="text-base text-gray-600 mt-1">Pendapatan Bulan Ini</div>
                </div>
            </div>
        </div>

        <!-- Transaksi Menunggu Persetujuan -->
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i data-feather="clock" class="report-box__icon text-theme-12"></i>
                        @if($summary['pending_count'] > 0)
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-theme-6 tooltip cursor-pointer"
                                title="{{ $summary['pending_count'] }} transaksi menunggu persetujuan admin">
                                {{ $summary['pending_count'] }} <i data-feather="alert-circle" class="w-4 h-4"></i>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="text-3xl font-bold leading-8 mt-6">{{ $summary['pending_count'] }}</div>
                    <div class="text-base text-gray-600 mt-1">Transaksi Menunggu Approval</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Transaksi Terbaru -->
<div class="col-span-12 mt-6">
    <div class="intro-y flex items-center h-10">
        <h2 class="text-lg font-medium truncate mr-5">
            10 Transaksi Terakhir
        </h2>
    </div>

    <div class="intro-y overflow-auto lg:overflow-visible mt-5">
        <table class="table table-report -mt-2">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">TANGGAL</th>
                    <th class="whitespace-nowrap">TIPE</th>
                    <th class="whitespace-nowrap">KATEGORI</th>
                    <th class="text-right whitespace-nowrap">JUMLAH</th>
                    <th class="text-center whitespace-nowrap">STATUS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $transaction)
                <tr class="intro-x">
                    <td class="whitespace-nowrap">
                        {{ $transaction->date->format('d M Y') }}
                    </td>
                    <td>
                        <div class="flex items-center">
                            @if($transaction->type == 'in')
                            <i data-feather="arrow-down-circle" class="w-4 h-4 mr-2 text-theme-9"></i>
                            <span>Pendapatan</span>
                            @else
                            <i data-feather="arrow-up-circle" class="w-4 h-4 mr-2 text-theme-6"></i>
                            <span>Belanja</span>
                            @endif
                        </div>
                    </td>
                    <td class="whitespace-nowrap">
                        {{ $transaction->category?->name ?? '-' }}
                    </td>
                    <td class="text-right font-medium whitespace-nowrap">
                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        @if($transaction->status == 'approved')
                        <div class="flex items-center justify-center text-theme-9">
                            <i data-feather="check-square" class="w-4 h-4 mr-1"></i> Disetujui
                        </div>
                        @elseif($transaction->status == 'rejected')
                        <div class="flex items-center justify-center text-theme-6">
                            <i data-feather="x-square" class="w-4 h-4 mr-1"></i> Ditolak
                        </div>
                        @else
                        <div class="flex items-center justify-center text-theme-12">
                            <i data-feather="clock" class="w-4 h-4 mr-1"></i> Pending
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        Belum ada transaksi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($recentTransactions->count() > 0)
    <div class="intro-y flex flex-wrap sm:flex-row sm:flex-no-wrap items-center mt-6">
        <a href="{{ route('petugas.transactions.index') }}" class="button bg-theme-1 text-white shadow-md mr-2">
            Lihat Semua Riwayat Transaksi
        </a>
    </div>
    @endif
</div>
@endsection
