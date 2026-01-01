@extends('layouts.main')

@section('title', 'Detail Transaksi')

@section('content')
<div class="col-span-12 mt-8">
    <!-- Breadcrumbs -->
    <div class="intro-y flex flex-wrap gap-2 items-center text-sm text-gray-600 mb-6">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-theme-1">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.transactions.index') }}" class="hover:text-theme-1">Transaksi</a>
        <span>/</span>
        <span class="font-medium text-gray-900 dark:text-white">Detail Transaksi</span>
    </div>

    <!-- Page Heading & Actions -->
    <div class="intro-y flex flex-col md:flex-row md:items-start md:justify-between gap-6 mb-8">
        <div>
            <div class="flex items-center gap-4">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">
                    Detail Transaksi {{ $transaction->code }}
                </h2>
            </div>
            <div class="flex items-center gap-4 mt-3">
                @if($transaction->status == 'pending')
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400">
                    <i data-feather="clock" class="w-4 h-4"></i>
                    Menunggu Persetujuan
                </span>
                @elseif($transaction->status == 'approved')
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold bg-theme-9/20 text-theme-9">
                    <i data-feather="check-circle" class="w-4 h-4"></i>
                    Disetujui
                </span>
                @else
                <span
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold bg-theme-6/20 text-theme-6">
                    <i data-feather="x-circle" class="w-4 h-4"></i>
                    Dibatalkan
                </span>
                @endif
                <span class="text-sm text-gray-500">
                    Dibuat pada {{ $transaction->created_at->format('d M Y') }}
                </span>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Tombol Kembali -->
            <a href="{{ route('admin.transactions.index') }}"
                class="button inline-flex items-center justify-center px-5 h-10 border text-gray-700 dark:border-dark-5 hover:bg-gray-100 dark:hover:bg-dark-4 transition shadow-sm">
                <i data-feather="arrow-left" class="w-4 h-4 mr-2"></i>
                <span>Kembali</span>
            </a>

            <!-- Tombol Validasi: Setujui & Batalkan (hanya jika pending) -->
            @if($transaction->status == 'pending')
            <form action="{{ route('admin.transactions.approve', $transaction) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="button bg-theme-9 text-white text-xs px-3 py-1 mr-2">
                    Setujui
                </button>
            </form>

            <form action="{{ route('admin.transactions.reject', $transaction) }}" method="POST" class="inline">
                @csrf
                <button type="submit" onclick="return confirm('Yakin batalkan transaksi ini?')"
                    class="button bg-theme-6 text-white text-xs px-3 py-1">
                    Batalkan
                </button>
            </form>
            @endif

        </div>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <!-- Left Column: Financial Details -->
        <div class="intro-y col-span-12 lg:col-span-8">
            <!-- Nominal Highlight -->
            <div class="intro-y box p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div>
                        <div class="text-sm text-gray-600 mb-2">Total Nominal Transaksi</div>
                        <div class="flex items-center gap-4">
                            @if($transaction->type == 'in')
                            <div class="w-12 h-12 rounded-lg bg-theme-9/20 flex items-center justify-center">
                                <i data-feather="arrow-down-circle" class="w-7 h-7 text-theme-9"></i>
                            </div>
                            @else
                            <div class="w-12 h-12 rounded-lg bg-theme-6/20 flex items-center justify-center">
                                <i data-feather="arrow-up-circle" class="w-7 h-7 text-theme-6"></i>
                            </div>
                            @endif
                            <div class="text-3xl font-bold text-gray-900 dark:text-white">
                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                    <div class="text-right md:text-left">
                        <div class="text-sm text-gray-600">Jenis Transaksi</div>
                        <div
                            class="text-lg font-semibold {{ $transaction->type == 'in' ? 'text-theme-9' : 'text-theme-6' }}">
                            {{ $transaction->type == 'in' ? 'Pendapatan Desa' : 'Belanja Desa' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Umum -->
            <div class="intro-y box">
                <div class="p-5 border-b border-gray-200 dark:border-dark-5">
                    <h3 class="font-medium text-lg">Informasi Umum</h3>
                </div>
                <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Kode Transaksi
                        </div>
                        <div class="font-medium">{{ $transaction->code }}</div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Tanggal Transaksi
                        </div>
                        <div class="font-medium">{{ $transaction->date->format('d F Y') }}</div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">
                            {{ $transaction->type == 'in' ? 'Sumber Dana' : 'Kategori Belanja' }}
                        </div>
                        <div class="font-medium">
                            {{ $transaction->type == 'in' ? $transaction->source : ($transaction->category?->name ?? '-') }}
                        </div>
                    </div>
                    <div>
                        <div class="text-xs uppercase tracking-wider text-gray-500 font-semibold mb-1">Status</div>
                        <div>
                            @if($transaction->status == 'pending')
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                <i data-feather="clock" class="w-3 h-3"></i> Menunggu Persetujuan
                            </span>
                            @elseif($transaction->status == 'approved')
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-theme-9/20 text-theme-9">
                                <i data-feather="check-circle" class="w-3 h-3"></i> Disetujui
                            </span>
                            @else
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-theme-6/20 text-theme-6">
                                <i data-feather="x-circle" class="w-3 h-3"></i> Dibatalkan
                            </span>
                            @endif
                        </div>
                    </div>

                    @if($transaction->description)
                    <div class="md:col-span-2">
                        <div class="text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Keterangan /
                            Uraian</div>
                        <div
                            class="bg-gray-50 dark:bg-dark-5 p-4 rounded-lg text-gray-700 dark:text-gray-300 leading-relaxed">
                            {{ $transaction->description }}
                        </div>
                    </div>
                    @endif

                    <div class="md:col-span-2">
                        <div class="text-xs uppercase tracking-wider text-gray-500 font-semibold mb-2">Petugas Input
                        </div>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-full bg-gray-200 dark:bg-dark-4 flex items-center justify-center text-sm font-bold text-gray-600">
                                {{ Str::upper(Str::substr($transaction->user->name, 0, 2)) }}
                            </div>
                            <div>
                                <div class="font-medium">{{ $transaction->user->name }}</div>
                                <div class="text-xs text-gray-500">Petugas Keuangan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Bukti & Riwayat -->
        <div class="intro-y col-span-12 lg:col-span-4">
            <!-- Bukti Transaksi -->
            <div class="intro-y box mb-6">
                <div class="p-5 border-b border-gray-200 dark:border-dark-5 flex items-center justify-between">
                    <h3 class="font-medium">Bukti Transaksi</h3>
                    <span class="text-xs px-2 py-1 bg-gray-100 dark:bg-dark-4 rounded">Lampiran</span>
                </div>
                <div class="p-5">
                    @if($transaction->proof)
                    <div
                        class="group relative aspect-video w-full overflow-hidden rounded-lg bg-gray-100 dark:bg-dark-5 border border-gray-200 dark:border-dark-4">
                        @if(Str::endsWith($transaction->proof, '.pdf'))
                        <iframe src="{{ asset('storage/' . $transaction->proof) }}" class="w-full h-full"></iframe>
                        @else
                        <img src="{{ asset('storage/' . $transaction->proof) }}" alt="Bukti transaksi"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @endif
                        <div
                            class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-4">
                            <a href="{{ asset('storage/' . $transaction->proof) }}" target="_blank"
                                class="w-10 h-10 rounded-full bg-white/90 flex items-center justify-center hover:bg-white shadow-lg">
                                <i data-feather="eye" class="w-5 h-5 text-gray-900"></i>
                            </a>
                            <a href="{{ asset('storage/' . $transaction->proof) }}" download
                                class="w-10 h-10 rounded-full bg-white/90 flex items-center justify-center hover:bg-white shadow-lg">
                                <i data-feather="download" class="w-5 h-5 text-gray-900"></i>
                            </a>
                        </div>
                    </div>
                    <div class="mt-4 text-center">
                        <a href="{{ asset('storage/' . $transaction->proof) }}" target="_blank"
                            class="button bg-theme-1 text-white inline-flex items-center gap-2">
                            <i data-feather="external-link" class="w-4 h-4"></i>
                            Lihat Fullscreen
                        </a>
                    </div>
                    @else
                    <div class="text-center py-12 text-gray-500">
                        <i data-feather="image" class="w-16 h-16 mx-auto mb-4 text-gray-300"></i>
                        <div>Tidak ada bukti diunggah.</div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Riwayat Aktivitas -->
            <div class="intro-y box">
                <div class="p-5 border-b border-gray-200 dark:border-dark-5">
                    <h3 class="font-medium">Riwayat Aktivitas</h3>
                </div>
                <div class="p-5">
                    <div class="relative pl-6 border-l-2 border-gray-200 dark:border-dark-5 space-y-6">
                        <div class="relative">
                            <div
                                class="absolute -left-2 top-1 w-3 h-3 rounded-full bg-theme-1 ring-4 ring-white dark:ring-dark-5">
                            </div>
                            <div class="text-xs text-gray-500">{{ $transaction->created_at->format('d M Y') }}</div>
                            <div class="font-medium mt-1">Transaksi dibuat</div>
                            <div class="text-xs text-gray-500">Oleh {{ $transaction->user->name }}</div>
                        </div>

                        @if($transaction->proof)
                        <div class="relative">
                            <div
                                class="absolute -left-2 top-1 w-3 h-3 rounded-full bg-gray-400 ring-4 ring-white dark:ring-dark-5">
                            </div>
                            <div class="text-xs text-gray-500">{{ $transaction->created_at->format('d M Y') }}</div>
                            <div class="font-medium mt-1">Bukti diunggah</div>
                        </div>
                        @endif

                        @if($transaction->status != 'pending' && $transaction->updated_at->gt($transaction->created_at))
                        <div class="relative">
                            <div
                                class="absolute -left-2 top-1 w-3 h-3 rounded-full {{ $transaction->status == 'approved' ? 'bg-theme-9' : 'bg-theme-6' }} ring-4 ring-white dark:ring-dark-5">
                            </div>
                            <div class="text-xs text-gray-500">{{ $transaction->updated_at->format('d M Y') }}</div>
                            <div class="font-medium mt-1">Transaksi
                                {{ $transaction->status == 'approved' ? 'disetujui' : 'dibatalkan' }}</div>
                            <div class="text-xs text-gray-500">Oleh {{ auth()->user()->name }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
