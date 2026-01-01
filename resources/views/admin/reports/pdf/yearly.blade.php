<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Tahunan {{ $year }}</title>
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

        .monthly-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        .monthly-table th,
        .monthly-table td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .monthly-table th {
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
            <h1 class="title">LAPORAN KEUANGAN TAHUNAN</h1>
            <p class="subtitle">Pemerintah {{ $setting->village_name ?? 'Desa' }}</p>
            <p class="subtitle">Tahun Anggaran {{ $year }}</p>
        </div>

        <!-- Ringkasan -->
        <h3>Ringkasan Keuangan Tahunan</h3>
        <table class="summary-table">
            <tr>
                <td class="label">Total Pendapatan</td>
                <td class="value text-green">Rp {{ number_format($income, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Total Belanja</td>
                <td class="value text-red">Rp {{ number_format($expense, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Sisa Lebih (SiLPA)</td>
                <td class="value">Rp {{ number_format($silpa, 0, ',', '.') }}</td>
            </tr>
        </table>

        <!-- Realisasi Per Bulan -->
        <h3 class="mt-4">Realisasi Keuangan Per Bulan</h3>
        <table class="monthly-table">
            <thead>
                <tr>
                    <th>Bulan</th>
                    <th class="text-right">Pendapatan</th>
                    <th class="text-right">Belanja</th>
                    <th class="text-right">Saldo</th>
                </tr>
            </thead>
            <tbody>
                @php
                $bulanIndonesia = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus',
                'September', 'Oktober', 'November', 'Desember'];
                @endphp
                @foreach($bulanIndonesia as $index => $namaBulan)
                @php
                $data = $monthlyData->firstWhere('month', $index + 1);
                $inc = $data ? $data->income : 0;
                $exp = $data ? $data->expense : 0;
                @endphp
                <tr>
                    <td>{{ $namaBulan }}</td>
                    <td class="text-right text-green">Rp {{ number_format($inc, 0, ',', '.') }}</td>
                    <td class="text-right text-red">Rp {{ number_format($exp, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($inc - $exp, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i') }} | Laporan ini merupakan dokumen resmi
            Pemerintah {{ $setting->village_name ?? 'Desa' }}
        </div>
    </div>
</body>

</html>
