@extends('layouts.main')

@section('title', 'Preview Laporan')

@section('content')
<div class="col-span-12 mt-8">
    <div class="intro-y flex flex-col sm:flex-row items-start sm:items-center">
        <div>
            <h2 class="text-lg font-medium">
                Preview Laporan Keuangan
            </h2>
            <div class="mt-1 text-sm text-gray-600">
                Ringkasan transaksi yang sudah disetujui
            </div>
        </div>
        <div class="sm:ml-auto mt-3 sm:mt-0 text-right">
            <div class="text-sm text-gray-500">Periode</div>
            <div class="font-medium">Seluruh Waktu</div>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-6">
        <!-- Pendapatan -->
        <div class="intro-y col-span-12 lg:col-span-6">
            <div class="box">
                <div class="flex items-center p-5 border-b border-gray-200 dark:border-dark-5">
                    <i data-feather="arrow-down-circle" class="w-6 h-6 text-theme-9 mr-3"></i>
                    <h2 class="font-medium">Pendapatan per Sumber</h2>
                </div>
                <div class="p-5">
                    @if($incomeBySource->isEmpty())
                        <div class="text-center text-gray-500 py-8">
                            Belum ada pendapatan yang disetujui.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($incomeBySource as $item)
                                <div class="flex justify-between">
                                    <div class="text-gray-700">{{ $item->source }}</div>
                                    <div class="font-semibold text-theme-9">
                                        Rp {{ number_format($item->total, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                            <div class="pt-4 border-t border-gray-200 dark:border-dark-5 flex justify-between">
                                <div class="font-medium">Total Pendapatan</div>
                                <div class="text-xl font-bold text-theme-9">
                                    Rp {{ number_format($incomeBySource->sum('total'), 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Belanja -->
        <div class="intro-y col-span-12 lg:col-span-6">
            <div class="box">
                <div class="flex items-center p-5 border-b border-gray-200 dark:border-dark-5">
                    <i data-feather="arrow-up-circle" class="w-6 h-6 text-theme-6 mr-3"></i>
                    <h2 class="font-medium">Belanja per Kategori</h2>
                </div>
                <div class="p-5">
                    @if($expenseByCategory->isEmpty())
                        <div class="text-center text-gray-500 py-8">
                            Belum ada belanja yang disetujui.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($expenseByCategory as $item)
                                <div class="flex justify-between">
                                    <div class="text-gray-700">{{ $item->category->name }}</div>
                                    <div class="font-semibold text-theme-6">
                                        Rp {{ number_format($item->total, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                            <div class="pt-4 border-t border-gray-200 dark:border-dark-5 flex justify-between">
                                <div class="font-medium">Total Belanja</div>
                                <div class="text-xl font-bold text-theme-6">
                                    Rp {{ number_format($expenseByCategory->sum('total'), 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Saldo -->
    <div class="intro-y box mt-6">
        <div class="p-6 text-center">
            <div class="text-lg font-medium text-gray-700 mb-2">
                Saldo Kas Desa (Transaksi Disetujui)
            </div>
            <div class="text-4xl font-bold text-theme-1">
                Rp {{ number_format(($incomeBySource->sum('total') ?? 0) - ($expenseByCategory->sum('total') ?? 0), 0, ',', '.') }}
            </div>
            <div class="mt-3 text-xs text-gray-500">
                * Hanya transaksi yang sudah disetujui oleh Admin
            </div>
        </div>
    </div>
</div>
@endsection
