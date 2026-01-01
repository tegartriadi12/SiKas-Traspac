@extends('layouts.main')

@section('title', 'Dashboard Admin')

@section('content')
<div class="col-span-12 mt-8">
    <div class="intro-y flex items-center">
        <h2 class="text-2xl font-bold mr-auto">Dashboard Admin</h2>
        <div class="text-sm text-gray-600">Tahun Anggaran {{ now()->year }}</div>
    </div>

    <!-- Ringkasan Kartu -->
    <div class="grid grid-cols-12 gap-6 mt-6">
        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-5 zoom-in">
                <div class="flex items-center">
                    <i data-feather="arrow-down-circle" class="w-10 h-10 text-theme-9"></i>
                    <div class="ml-auto text-right">
                        <div class="text-xs text-gray-500">Seluruh waktu</div>
                    </div>
                </div>
                <div class="text-2xl font-bold mt-4">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
                <div class="text-base text-gray-600 mt-1">Total Pemasukan Disetujui</div>
            </div>
        </div>

        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-5 zoom-in">
                <div class="flex items-center">
                    <i data-feather="arrow-up-circle" class="w-10 h-10 text-theme-6"></i>
                </div>
                <div class="text-2xl font-bold mt-4">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
                <div class="text-base text-gray-600 mt-1">Total Pengeluaran Disetujui</div>
            </div>
        </div>

        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-5 zoom-in">
                <div class="flex items-center">
                    <i data-feather="dollar-sign" class="w-10 h-10 text-theme-1"></i>
                </div>
                <div class="text-2xl font-bold mt-4">Rp {{ number_format($saldoKas, 0, ',', '.') }}</div>
                <div class="text-base text-gray-600 mt-1">Saldo Kas Desa</div>
            </div>
        </div>

        <div class="intro-y col-span-12 sm:col-span-6 lg:col-span-3">
            <div class="box p-5 zoom-in">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="text-2xl font-bold">{{ $totalTransactions }}</div>
                        <div class="text-base text-gray-600">Total Transaksi</div>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-theme-12">{{ $pendingTransactions }}</div>
                        <div class="text-sm text-gray-600">Pending</div>
                    </div>
                </div>
                <a href="{{ route('admin.transactions.pending') }}"
                    class="text-theme-1 hover:underline text-sm font-medium">
                    Lihat pending →
                </a>
            </div>
        </div>
    </div>

    <!-- Grafik -->
    <div class="intro-y box mt-6 p-5">
        <h2 class="text-lg font-medium mb-5">Grafik Pemasukan vs Pengeluaran Tahun {{ now()->year }}</h2>
        <canvas id="chart-income-expense" height="200"></canvas>
    </div>

    <!-- Recent Pending -->
    @if($pendingTransactions > 0)
    <div class="intro-y box mt-6">
        <div class="flex items-center p-5 border-b border-gray-200 dark:border-dark-5">
            <h2 class="text-lg font-medium">Transaksi Menunggu Validasi</h2>
            <span
                class="ml-auto px-3 py-1 bg-theme-12/20 text-theme-12 rounded-full text-sm">{{ $pendingTransactions }}</span>
        </div>
        <div class="p-5">
            <div class="space-y-4">
                @foreach($recentPending as $trx)
                <div class="flex items-center justify-between py-3 border-b last:border-0">
                    <div class="flex items-center">
                        @if($trx->type == 'in')
                        <i data-feather="arrow-down-circle" class="w-5 h-5 text-theme-9 mr-3"></i>
                        @else
                        <i data-feather="arrow-up-circle" class="w-5 h-5 text-theme-6 mr-3"></i>
                        @endif
                        <div>
                            <div class="font-medium">{{ $trx->code }}</div>
                            <div class="text-sm text-gray-600">
                                {{ $trx->user->name }} • {{ $trx->date->format('d M Y') }} • Rp
                                {{ number_format($trx->amount, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.transactions.show', $trx) }}"
                        class="button bg-theme-1 text-white px-4 py-2 rounded text-sm">
                        Validasi
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const canvas = document.getElementById('chart-income-expense');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov',
                    'Des'
                ],
                datasets: [{
                        label: 'Pemasukan',
                        data: @json($monthlyIncome),
                        borderColor: '#00d27a',
                        backgroundColor: 'rgba(0, 210, 122, 0.1)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($monthlyExpense),
                        borderColor: '#f44336',
                        backgroundColor: 'rgba(244, 67, 54, 0.1)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => 'Rp ' + value.toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    });

</script>
@endsection
