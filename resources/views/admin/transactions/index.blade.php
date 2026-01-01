@extends('layouts.main')

@section('title', 'Semua Transaksi')

@section('content')
<div class="col-span-12 mt-8">
    <div class="intro-y flex items-center justify-between">
        <h2 class="text-lg font-medium">Semua Transaksi</h2>
        <a href="{{ route('admin.transactions.pending') }}" class="text-theme-1 hover:underline">
            Lihat Pending ({{ $pendingTransactions ?? 0 }})
        </a>
    </div>

    <div class="intro-y box mt-5">
        <div class="overflow-x-auto">
            <table class="table table-report">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Petugas</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $trx)
                    <tr>
                        <td>{{ $trx->code }}</td>
                        <td>{{ $trx->date->format('d M Y') }}</td>
                        <td>
                            @if($trx->type == 'in')
                            <span class="text-theme-9">Pendapatan</span>
                            @else
                            <span class="text-theme-6">Belanja</span>
                            @endif
                        </td>
                        <td>{{ $trx->user->name }}</td>
                        <td class="font-medium">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                        <td>
                            @if($trx->status == 'pending')
                            <span class="bg-amber-100 text-amber-700 px-2 py-1 rounded">Pending</span>
                            @elseif($trx->status == 'approved')
                            <span class="bg-theme-9/20 text-theme-9 px-2 py-1 rounded">Approved</span>
                            @else
                            <span class="bg-theme-6/20 text-theme-6 px-2 py-1 rounded">Cancel</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.transactions.show', $trx) }}" class="text-theme-1 mr-3">Detail</a>
                            @if($trx->status == 'pending')
                            <a href="{{ route('admin.transactions.edit', $trx) }}" class="text-theme-12 mr-3">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-5">{{ $transactions->links() }}</div>
        </div>
    </div>
</div>
@endsection
