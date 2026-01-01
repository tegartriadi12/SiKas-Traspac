@extends('layouts.main')

@section('title', 'Daftar Transaksi Keuangan Desa')

@section('content')
<div class="col-span-12 mt-8">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <i data-feather="file-text" class="w-6 h-6 text-theme-1"></i>
            <h2 class="text-2xl font-bold">Transaksi Keuangan Desa</h2>
        </div>
        <a href="{{ route('warga.dashboard') }}" class="text-sm text-theme-1 hover:underline flex items-center gap-1">
            <i data-feather="arrow-left" class="w-4 h-4"></i>
            Kembali ke Dashboard
        </a>
    </div>

    <!-- FILTER + DOWNLOAD -->
    <div class="box p-5 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

            <div>
                <label class="form-label">Periode Bulan</label>
                <input type="month" name="month" value="{{ request('month') }}" class="input w-full border mt-2">
            </div>

            <div>
                <button type="submit"
                    class="button bg-theme-1 text-white w-full flex items-center justify-center gap-2">
                    <i data-feather="filter" class="w-4 h-4"></i>
                    Terapkan Filter
                </button>
            </div>

            <div class="md:col-span-2 text-right">
                <a href="{{ route('warga.reports.pdf', ['period' => request('month') ?? now()->format('Y-m')]) }}"
                    class="button bg-red-600 text-white inline-flex items-center gap-2 shadow">
                    <i data-feather="download" class="w-4 h-4"></i>
                    Unduh Laporan PDF
                </a>
            </div>

        </form>
    </div>

    <!-- TABEL TRANSAKSI -->
    <div class="box overflow-x-auto">
        <table class="table table-report">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Sumber / Kategori</th>
                    <th>Nominal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                <tr class="hover:bg-gray-50 transition">
                    <td>
                        <div class="text-sm font-medium">
                            {{ $trx->date->format('d M Y') }}
                        </div>
                    </td>

                    <td>
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            {{ $trx->type === 'in'
                                ? 'bg-theme-9 text-white'
                                : 'bg-theme-6 text-white' }}">
                            {{ $trx->type === 'in' ? 'Pendapatan' : 'Belanja' }}
                        </span>
                    </td>

                    <td>
                        <div class="font-medium">
                            {{ $trx->type === 'in' ? $trx->source : $trx->category->name }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ $trx->type === 'in' ? 'Sumber Dana' : 'Kategori Pengeluaran' }}
                        </div>
                    </td>

                    <td class="font-bold
                        {{ $trx->type === 'in' ? 'text-theme-9' : 'text-theme-6' }}">
                        Rp {{ number_format($trx->amount, 0, ',', '.') }}
                    </td>

                    <td class="text-sm text-gray-600">
                        {{ Str::limit($trx->description, 60) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-10 text-gray-500">
                        <i data-feather="inbox" class="w-10 h-10 mx-auto mb-3"></i>
                        Tidak ada transaksi pada periode ini
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- PAGINATION -->
        <div class="p-5 border-t">
            {{ $transactions->links() }}
        </div>
    </div>

</div>
@endsection
