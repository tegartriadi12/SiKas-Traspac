@extends('layouts.main')

@section('title', 'Validasi Transaksi Pending')

@section('content')
<div class="col-span-12 mt-8">
    <h2 class="text-lg font-medium intro-y">Validasi Transaksi Pending</h2>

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
                        <th>Aksi Validasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $trx)
                    <tr>
                        <td>{{ $trx->code }}</td>
                        <td>{{ $trx->date->format('d M Y') }}</td>
                        <td>{{ $trx->type == 'in' ? 'Pendapatan' : 'Belanja' }}</td>
                        <td>{{ $trx->user->name }}</td>
                        <td>Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('admin.transactions.approve', $trx) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="button bg-theme-9 text-white text-xs px-3 py-1 mr-2">Setujui</button>
                            </form>
                            <form action="{{ route('admin.transactions.reject', $trx) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" onclick="return confirm('Yakin batalkan transaksi ini?')"
                                    class="button bg-theme-6 text-white text-xs px-3 py-1">Batalkan</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
