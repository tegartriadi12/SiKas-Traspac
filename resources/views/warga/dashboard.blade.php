@extends('layouts.main')

@section('title', 'Dashboard Warga')

@section('content')
<div class="col-span-12 mt-8">
    <div class="intro-y flex items-center h-10">
        <h2 class="text-lg font-medium truncate mr-5">
            Ringkasan Keuangan Desa
        </h2>
        <a href="{{ route('warga.dashboard') }}" class="ml-auto flex items-center text-theme-1">
            <i data-feather="refresh-ccw" class="w-4 h-4 mr-3"></i> Reload Data
        </a>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">
        <!-- Total Pemasukan (Seluruh Waktu) -->
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i data-feather="arrow-down-circle" class="report-box__icon text-theme-9"></i>
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-theme-9 tooltip cursor-pointer"
                                title="Total pemasukan keseluruhan">
                                Total <i data-feather="info" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold leading-8 mt-6">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </div>
                    <div class="text-base text-gray-600 mt-1">Total Pemasukan</div>
                </div>
            </div>
        </div>

        <!-- Total Pengeluaran (Seluruh Waktu) -->
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i data-feather="arrow-up-circle" class="report-box__icon text-theme-6"></i>
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-theme-9 tooltip cursor-pointer"
                                title="Total pengeluaran keseluruhan">
                                Total <i data-feather="info" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold leading-8 mt-6">
                        Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </div>
                    <div class="text-base text-gray-600 mt-1">Total Pengeluaran</div>
                </div>
            </div>
        </div>

        <!-- Saldo Kas Desa -->
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i data-feather="dollar-sign" class="report-box__icon text-theme-1"></i>
                        <div class="ml-auto">
                            <div class="report-box__indicator bg-theme-9 tooltip cursor-pointer" title="Saldo saat ini">
                                Saat Ini <i data-feather="info" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold leading-8 mt-6">
                        Rp {{ number_format($saldo, 0, ',', '.') }}
                    </div>
                    <div class="text-base text-gray-600 mt-1">Saldo Kas Desa</div>
                </div>
            </div>
        </div>

        <!-- Jumlah Transaksi Bulan Ini -->
        <div class="col-span-12 sm:col-span-6 xl:col-span-3 intro-y">
            <div class="report-box zoom-in">
                <div class="box p-5">
                    <div class="flex">
                        <i data-feather="activity" class="report-box__icon text-theme-12"></i>
                    </div>
                    <div class="text-3xl font-bold leading-8 mt-6">
                        {{ $transactionCountThisMonth ?? 0 }}
                    </div>
                    <div class="text-base text-gray-600 mt-1">Transaksi Bulan Ini</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pengumuman Keuangan -->
<div class="col-span-12 mt-8">
    <div class="intro-y flex items-center h-10">
        <h2 class="text-lg font-medium truncate mr-5">
            Pengumuman Keuangan
        </h2>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">
        @forelse($announcements as $ann)
        <div class="col-span-12 md:col-span-6 intro-y">
            <div class="box p-5 zoom-in">
                <h3 class="font-semibold text-lg">{{ $ann->title }}</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Dipublikasikan: {{ $ann->published_at->format('d M Y') }}
                </p>
                <div class="mt-3 text-gray-700">{!! nl2br(e($ann->content)) !!}</div>
            </div>
        </div>
        @empty
        <div class="col-span-12">
            <div class="box p-8 text-center text-gray-500">
                Belum ada pengumuman keuangan.
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Tombol Lihat Daftar Transaksi -->
<div class="col-span-12 mt-8 text-center">
    <a href="{{ route('warga.transactions') }}" class="button bg-theme-1 text-white shadow-md inline-flex items-center">
        <i data-feather="list" class="w-5 h-5 mr-2"></i>
        Lihat Daftar Transaksi Lengkap
    </a>
</div>
@endsection
