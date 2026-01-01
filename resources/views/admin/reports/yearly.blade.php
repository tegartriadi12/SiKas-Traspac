@extends('layouts.main')

@section('title', 'Laporan Tahunan')

@section('content')
<div class="col-span-12 mt-8">
    <div class="intro-y flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Laporan Tahunan</h2>
            <div class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                Tahun Anggaran {{ $year }}
            </div>
        </div>

        <!-- Filter Tahun + Tombol PDF -->
        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('admin.reports.yearly') }}" method="GET">
                <select name="year"
                    class="input border rounded-lg px-5 py-2.5 text-sm font-medium focus:ring-2 focus:ring-primary/30 focus:border-primary transition"
                    onchange="this.form.submit()">
                    @foreach($years as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                        Tahun {{ $y }}
                    </option>
                    @endforeach
                </select>
            </form>

            <!-- Tombol Ekspor PDF -->
            <a href="{{ route('admin.reports.yearly.pdf', ['year' => $year]) }}"
                class="inline-flex items-center gap-2.5 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-xl shadow-lg hover:shadow-xl transition-all hover:-translate-y-0.5">
                <i data-feather="file-text" class="w-5 h-5"></i>
                Ekspor PDF
            </a>
        </div>
    </div>

    <!-- Kartu Ringkasan Tahunan -->
    <div class="grid grid-cols-12 gap-6 mt-6">
        <!-- Total Pendapatan -->
        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-6 rounded-2xl shadow-lg zoom-in">
                <div class="flex items-center justify-between mb-4">
                    <i data-feather="arrow-down-circle" class="w-12 h-12 text-theme-9 opacity-80"></i>
                    <span class="text-xs text-slate-500">Tahun {{ $year }}</span>
                </div>
                <div class="text-3xl font-bold text-slate-900 dark:text-white">
                    Rp {{ number_format($income, 0, ',', '.') }}
                </div>
                <div class="text-base text-slate-600 dark:text-slate-400 mt-2">Total Pendapatan</div>
            </div>
        </div>

        <!-- Total Belanja -->
        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-6 rounded-2xl shadow-lg zoom-in">
                <div class="flex items-center justify-between mb-4">
                    <i data-feather="arrow-up-circle" class="w-12 h-12 text-theme-6 opacity-80"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 dark:text-white">
                    Rp {{ number_format($expense, 0, ',', '.') }}
                </div>
                <div class="text-base text-slate-600 dark:text-slate-400 mt-2">Total Belanja</div>
            </div>
        </div>

        <!-- Sisa Lebih (SiLPA) -->
        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-6 rounded-2xl shadow-lg zoom-in">
                <div class="flex items-center justify-between mb-4">
                    <i data-feather="dollar-sign" class="w-12 h-12 text-theme-1 opacity-80"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 dark:text-white">
                    Rp {{ number_format($silpa, 0, ',', '.') }}
                </div>
                <div class="text-base text-slate-600 dark:text-slate-400 mt-2">Sisa Lebih (SiLPA)</div>
            </div>
        </div>

        <!-- Total Nilai Transaksi -->
        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-6 rounded-2xl shadow-lg zoom-in">
                <div class="flex items-center justify-between mb-4">
                    <i data-feather="activity" class="w-12 h-12 text-theme-12 opacity-80"></i>
                </div>
                <div class="text-3xl font-bold text-slate-900 dark:text-white">
                    Rp {{ number_format($income + $expense, 0, ',', '.') }}
                </div>
                <div class="text-base text-slate-600 dark:text-slate-400 mt-2">Total Nilai Transaksi</div>
            </div>
        </div>
    </div>

    <!-- Grafik Tahunan -->
    <div class="intro-y box rounded-2xl mt-8 overflow-hidden shadow-lg">
        <div class="p-6 border-b border-slate-200 dark:border-darkmode-400 bg-slate-50 dark:bg-darkmode-700">
            <h3 class="text-lg font-semibold">Grafik Pendapatan vs Belanja Tahun {{ $year }}</h3>
        </div>
        <div class="p-6">
            <canvas id="chart-yearly" height="300"></canvas>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chart-yearly').getContext('2d');

    // Siapkan data dari $monthlyData (pad dengan 0 jika bulan tidak ada data)
    const incomeData = @json($monthlyData - > pluck('income') - > pad(12, 0));
    const expenseData = @json($monthlyData - > pluck('expense') - > pad(12, 0));

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
                'Oktober', 'November', 'Desember'
            ],
            datasets: [{
                    label: 'Pendapatan',
                    data: incomeData,
                    borderColor: '#00d27a',
                    backgroundColor: 'rgba(0, 210, 122, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#00d27a',
                    pointRadius: 5,
                    pointHoverRadius: 7
                },
                {
                    label: 'Belanja',
                    data: expenseData,
                    borderColor: '#f44336',
                    backgroundColor: 'rgba(244, 67, 54, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#f44336',
                    pointRadius: 5,
                    pointHoverRadius: 7
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: 14
                        },
                        padding: 20,
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            let label = context.dataset.label || '';
                            if (label) label += ': ';
                            label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp ' + value.toLocaleString('id-ID')
                    },
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });

</script>
@endsection
