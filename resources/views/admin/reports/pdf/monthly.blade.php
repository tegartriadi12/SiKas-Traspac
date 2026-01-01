<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Bulanan {{ $monthName }} {{ $year }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header img {
            max-height: 80px;
            margin-bottom: 15px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
        }

        .subtitle {
            font-size: 14px;
            color: #555;
            margin: 5px 0 0;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .summary-table th,
        .summary-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        .summary-table th {
            background-color: #f8f8f8;
            font-weight: bold;
        }

        .summary-table .label {
            width: 70%;
        }

        .summary-table .value {
            text-align: right;
            font-weight: bold;
        }

        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        .detail-table th,
        .detail-table td {
            border: 1px solid #ccc;
            padding: 8px;
            font-size: 11px;
        }

        .detail-table th {
            background-color: #f0f0f0;
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-green {
            color: #16a34a;
        }

        .text-red {
            color: #dc2626;
        }

        .footer {
            text-align: center;
            margin-top: 60px;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 20px;
        }

    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            @if($setting->logo)
            <img src="{{ public_path('storage/' . $setting->logo) }}" alt="Logo Desa">
            @endif
            <h1 class="title">LAPORAN KEUANGAN BULANAN</h1>
            <p class="subtitle">Pemerintah {{ $setting->village_name ?? 'Desa' }}</p>
            <p class="subtitle">{{ $monthName }} {{ $year }}</p>
        </div>

        <!-- Ringkasan -->
        <h3>Ringkasan Keuangan</h3>
        <table class="summary-table">
            <tr>
                <td class="label">Total Pemasukan</td>
                <td class="value text-green">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Total Pengeluaran</td>
                <td class="value text-red">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Saldo Akhir Bulan</td>
                <td class="value">Rp {{ number_format($balance, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Realisasi Belanja</td>
                <td class="value">{{ $realizationPercentage }}%</td>
            </tr>
        </table>

        <!-- Detail Transaksi -->
        <h3>Detail Transaksi</h3>
        <table class="detail-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kode</th>
                    <th>Kategori</th>
                    <th>Uraian</th>
                    <th>Pemasukan</th>
                    <th>Pengeluaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $i => $trx)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $trx->date->format('d/m/Y') }}</td>
                    <td>{{ $trx->code ?? 'TRX-' . $trx->id }}</td>
                    <td>{{ $trx->category?->name ?? '-' }}</td>
                    <td>{{ $trx->description ?? '-' }}</td>
                    <td class="text-right {{ $trx->type == 'in' ? 'text-green' : '' }}">
                        {{ $trx->type == 'in' ? number_format($trx->amount, 0, ',', '.') : '-' }}
                    </td>
                    <td class="text-right {{ $trx->type == 'out' ? 'text-red' : '' }}">
                        {{ $trx->type == 'out' ? number_format($trx->amount, 0, ',', '.') : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada transaksi pada periode ini</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i') }} | Laporan ini merupakan dokumen resmi
            Pemerintah {{ $setting->village_name ?? 'Desa' }}
        </div>
    </div>
</body>

</html>
