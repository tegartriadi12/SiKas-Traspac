<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Kas Warga</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .header p {
            margin: 4px 0;
            font-size: 12px;
        }

        .info {
            margin-bottom: 15px;
        }

        .info table {
            width: 100%;
        }

        .info td {
            padding: 2px 0;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            border: 1px solid #999;
            padding: 6px;
        }

        table.data th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }

        table.data td {
            vertical-align: middle;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total {
            font-weight: bold;
            background-color: #fafafa;
        }

        .footer {
            margin-top: 30px;
            width: 100%;
        }

        .footer td {
            text-align: center;
            padding-top: 40px;
        }

    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <h2>Laporan Kas Warga</h2>
        <p>Periode: {{ $periode ?? '-' }}</p>
        <p>Tanggal Cetak: {{ now()->format('d-m-Y') }}</p>
    </div>

    {{-- INFO --}}
    <div class="info">
        <table>
            <tr>
                <td width="120">Nama Wilayah</td>
                <td width="10">:</td>
                <td>{{  $setting->village_name  }}</td>
            </tr>
            <tr>
                <td>Dicetak Oleh</td>
                <td>:</td>
                <td>{{ auth()->user()->name ?? '-' }}</td>
            </tr>
        </table>
    </div>

    {{-- TABLE DATA --}}
    <table class="data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th>Keterangan</th>
                <th width="15%">Jenis</th>
                <th width="20%">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php
            $totalMasuk = 0;
            $totalKeluar = 0;
            @endphp

            @forelse ($reports as $i => $item)
            @php
            if ($item->type === 'in') {
            $totalMasuk += $item->amount;
            } else {
            $totalKeluar += $item->amount;
            }
            @endphp

            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($item->date)->format('d-m-Y') }}</td>
                <td>{{ $item->description }}</td>
                <td class="text-center">
                    {{ $item->type === 'in' ? 'Masuk' : 'Keluar' }}
                </td>
                <td class="text-right">
                    {{ number_format($item->amount, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>

        {{-- TOTAL --}}
        <tfoot>
            <tr class="total">
                <td colspan="4" class="text-right">Total Masuk</td>
                <td class="text-right">
                    {{ number_format($totalMasuk, 0, ',', '.') }}
                </td>
            </tr>
            <tr class="total">
                <td colspan="4" class="text-right">Total Keluar</td>
                <td class="text-right">
                    {{ number_format($totalKeluar, 0, ',', '.') }}
                </td>
            </tr>
            <tr class="total">
                <td colspan="4" class="text-right">Saldo</td>
                <td class="text-right">
                    {{ number_format($totalMasuk - $totalKeluar, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- FOOTER --}}
    <table class="footer">
        <tr>
            <td>
                Mengetahui,<br>
                Ketua RT
                <br><br><br>
                ______________________
            </td>
            <td>
                Bendahara
                <br><br><br>
                ______________________
            </td>
        </tr>
    </table>

</body>

</html>
