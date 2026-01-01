@extends('layouts.main')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="col-span-12 mt-8">
    <div class="intro-y flex items-center h-10">
        <h2 class="text-lg font-medium truncate mr-5">
            Riwayat Transaksi
        </h2>
        <a href="{{ route('petugas.dashboard') }}" class="ml-auto flex items-center text-theme-1">
            <i data-feather="arrow-left" class="w-4 h-4 mr-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="intro-y mt-5">
        <div class="alert alert-success show flex items-center mb-6">
            <i data-feather="check-circle" class="w-6 h-6 mr-3"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="ml-auto">
                <i data-feather="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
    @endif

    <!-- Tabel Riwayat Transaksi -->
    <div class="intro-y box mt-5">
        <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200">
            <h2 class="text-lg font-medium mr-auto">
                Daftar Semua Transaksi
            </h2>
            <div class="text-sm text-gray-600">
                Total: {{ $transactions->total() }} transaksi
            </div>
        </div>

        <div class="overflow-x-auto lg:overflow-visible">
            <table class="table table-report -mt-2">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap">KODE</th>
                        <th class="whitespace-nowrap">TANGGAL</th>
                        <th class="whitespace-nowrap">JENIS</th>
                        <th class="whitespace-nowrap">KATEGORI / SUMBER</th>
                        <th class="text-right whitespace-nowrap">NOMINAL</th>
                        <th class="text-center whitespace-nowrap">STATUS</th>
                        <th class="text-center whitespace-nowrap">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr class="intro-x zoom-in">
                        <td class="whitespace-nowrap">
                            <div class="font-medium">{{ $trx->code }}</div>
                        </td>
                        <td class="whitespace-nowrap">
                            {{ $trx->date->format('d M Y') }}
                        </td>
                        <td>
                            <div class="flex items-center">
                                @if($trx->type == 'in')
                                <i data-feather="arrow-down-circle" class="w-4 h-4 mr-2 text-theme-9"></i>
                                <span class="text-theme-9 font-medium">Pendapatan</span>
                                @else
                                <i data-feather="arrow-up-circle" class="w-4 h-4 mr-2 text-theme-6"></i>
                                <span class="text-theme-6 font-medium">Belanja</span>
                                @endif
                            </div>
                        </td>
                        <td class="whitespace-nowrap">
                            {{ $trx->type == 'in' ? $trx->source : ($trx->category?->name ?? '-') }}
                        </td>
                        <td class="text-right font-medium whitespace-nowrap">
                            Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @if($trx->status == 'pending')
                            <div class="flex items-center justify-center text-theme-12">
                                <i data-feather="clock" class="w-4 h-4 mr-2"></i> Pending
                            </div>
                            @elseif($trx->status == 'approved')
                            <div class="flex items-center justify-center text-theme-9">
                                <i data-feather="check-square" class="w-4 h-4 mr-2"></i> Disetujui
                            </div>
                            @else
                            <div class="flex items-center justify-center text-theme-6">
                                <i data-feather="x-square" class="w-4 h-4 mr-2"></i> Dibatalkan
                            </div>
                            @endif
                        </td>
                        <td class="table-report__action w-56">
                            <div class="flex justify-center items-center">
                                <a href="{{ route('petugas.transactions.show', $trx) }}"
                                    class="flex items-center mr-3 text-theme-1 hover:text-theme-9">
                                    <i data-feather="eye" class="w-4 h-4 mr-1"></i> Lihat
                                </a>
                                @if($trx->status == 'pending')
                                <a href="{{ route('petugas.transactions.edit', $trx) }}"
                                    class="flex items-center text-theme-12 hover:text-blue-800">
                                    <i data-feather="edit" class="w-4 h-4 mr-1"></i> Edit
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-gray-500">
                            <i data-feather="inbox" class="w-16 h-16 mx-auto mb-4 text-gray-300"></i>
                            <div>Belum ada transaksi yang diinput.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Midone Style -->
        <div class="intro-y flex flex-wrap sm:flex-row sm:flex-nowrap items-center p-5 border-t border-gray-200">
            <ul class="pagination">
                {{ $transactions->links()}}
            </ul>
            <div class="sm:ml-auto mt-3 sm:mt-0 text-gray-600">
                Menampilkan {{ $transactions->firstItem() }} - {{ $transactions->lastItem() }}
                dari {{ $transactions->total() }} data
            </div>
        </div>
    </div>
</div>
@endsection
