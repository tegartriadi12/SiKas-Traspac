@extends('layouts.main')

@section('title', 'Ekspor Laporan')

@section('content')
<div class="col-span-12 mt-8">
    <div class="intro-y">
        <h2 class="text-2xl font-bold flex items-center gap-3">
            <i data-feather="download-cloud" class="w-7 h-7 text-primary"></i>
            Ekspor Laporan Keuangan
        </h2>
        <p class="text-gray-600 mt-2">Unduh laporan resmi dalam format PDF untuk pertanggungjawaban</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-10">
        <!-- Bulanan -->
        <div
            class="box p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all border border-slate-200 dark:border-darkmode-400">
            <div class="text-center">
                <i data-feather="calendar" class="w-16 h-16 text-primary mx-auto mb-6"></i>
                <h3 class="text-xl font-bold mb-3">Laporan Bulanan</h3>
                <p class="text-gray-600 mb-8">Pilih bulan dan tahun untuk ekspor laporan bulanan</p>

                <form action="{{ route('admin.reports.monthly.pdf') }}" method="GET" class="space-y-4">
                    <select name="month" class="input w-full border rounded-lg px-4 py-3" required>
                        @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ now()->month == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
                        @endforeach
                    </select>
                    <select name="year" class="input w-full border rounded-lg px-4 py-3" required>
                        @foreach(range(now()->year - 2, now()->year) as $y)
                        <option value="{{ $y }}" {{ now()->year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="group relative w-full flex items-center justify-center gap-3 px-6 py-4 bg-red-600 hover:bg-red-700 text-white font-semibold text-base rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 active:translate-y-0 focus:outline-none focus:ring-4 focus:ring-red-500/30">

                        <!-- Ikon dengan efek hover -->
                        <i data-feather="download-cloud"
                            class="w-6 h-6 transition-transform duration-300 group-hover:scale-110"></i>

                        <!-- Teks -->
                        <span>Unduh PDF Bulanan</span>

                        <!-- Shine Effect Halus -->
                        <span
                            class="absolute inset-0 bg-white opacity-0 group-hover:opacity-20 rounded-xl transition-opacity duration-500 skew-x-12 translate-x-full group-hover:translate-x-0"></span>

                        <!-- Ring Pulse saat hover -->
                        <span
                            class="absolute inset-0 rounded-xl ring-4 ring-red-500/30 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Tahunan -->
        <div
            class="box p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all border border-slate-200 dark:border-darkmode-400">
            <div class="text-center">
                <i data-feather="book-open" class="w-16 h-16 text-indigo-500 mx-auto mb-6"></i>
                <h3 class="text-xl font-bold mb-3">Laporan Tahunan</h3>
                <p class="text-gray-600 mb-8">Ekspor laporan lengkap akhir tahun anggaran</p>

                <form action="{{ route('admin.reports.yearly.pdf') }}" method="GET">
                    <select name="year" class="input w-full border rounded-lg px-4 py-3 mb-6" required>
                        @foreach(range(now()->year - 3, now()->year) as $y)
                        <option value="{{ $y }}" {{ now()->year == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="group relative w-full flex items-center justify-center gap-3.5 px-8 py-4 text-white font-semibold text-base rounded-xl shadow-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 active:translate-y-0 focus:outline-none focus:ring-4 focus:ring-indigo-500/30 overflow-hidden"
                        style="background: linear-gradient(to right, #6366f1, #8b5cf6);">

                        <!-- Ikon -->
                        <i data-feather="download-cloud"
                            class="w-6 h-6 transition-all duration-300 group-hover:scale-110 group-hover:-rotate-3"></i>

                        <!-- Teks -->
                        <span class="relative z-10 tracking-wide">Unduh PDF Tahunan</span>

                        <!-- Shine Effect -->
                        <span
                            class="absolute inset-0 bg-white/20 opacity-0 group-hover:opacity-100 translate-x-full group-hover:translate-x-0 transition-transform duration-700 skew-x-12"></span>

                        <!-- Ring Pulse -->
                        <span
                            class="absolute inset-0 rounded-xl ring-4 ring-indigo-500/30 opacity-0 group-hover:opacity-100 scale-95 group-hover:scale-105 transition-all duration-500"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
