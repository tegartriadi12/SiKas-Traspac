@extends('layouts.main')

@section('title', 'Edit Transaksi')

@section('content')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium mr-auto">
        Edit Transaksi {{ $transaction->code }}
    </h2>
</div>

@if($transaction->status == 'pending')
<div class="intro-y mt-6">
    <div
        class="box p-6 bg-gradient-to-r from-amber-50 to-yellow-50 dark:from-amber-900/30 dark:to-yellow-900/20 border border-amber-200 dark:border-amber-700 rounded-xl shadow-sm">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
            <!-- Icon Section -->
            <div class="flex-shrink-0">
                <div
                    class="w-14 h-14 rounded-full bg-amber-100 dark:bg-amber-800/50 flex items-center justify-center shadow-inner">
                    <i data-feather="clock" class="w-8 h-8 text-amber-600 dark:text-amber-300"></i>
                </div>
            </div>

            <!-- Content Section -->
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-2">
                    <h3 class="text-lg font-semibold text-amber-900 dark:text-amber-100">
                        Status Transaksi: Pending
                    </h3>
                    <span
                        class="px-3 py-1 text-xs font-bold uppercase tracking-wider bg-amber-200 dark:bg-amber-700 text-amber-800 dark:text-amber-100 rounded-full">
                        Menunggu Persetujuan
                    </span>
                </div>
                <p class="text-amber-800 dark:text-amber-200 leading-relaxed">
                    Anda sedang mengedit transaksi yang belum disetujui. Perubahan yang Anda buat tidak akan memengaruhi
                    saldo kas desa hingga transaksi ini <strong>disetujui oleh Admin</strong>.
                </p>
            </div>

            <!-- Optional Action (jika diperlukan di masa depan) -->
            <!--
            <div class="flex-shrink-0">
                <button class="flex items-center gap-2 px-4 py-2 text-sm font-medium text-amber-700 dark:text-amber-200 hover:bg-amber-100 dark:hover:bg-amber-800/50 rounded-lg transition">
                    <i data-feather="history" class="w-4 h-4"></i>
                    Lihat Log
                </button>
            </div>
            -->
        </div>
    </div>
</div>
@endif

<!-- BEGIN: Form Layout -->
<div class="intro-y box mt-5">
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200 dark:border-dark-5">
        <h2 class="text-lg font-medium mr-auto">
            Formulir Edit Transaksi
        </h2>
        <div class="flex items-center {{ $transaction->type == 'in' ? 'text-theme-9' : 'text-theme-6' }}">
            @if($transaction->type == 'in')
            <i data-feather="arrow-down-circle" class="w-5 h-5 mr-2"></i>
            Pendapatan Desa
            @else
            <i data-feather="arrow-up-circle" class="w-5 h-5 mr-2"></i>
            Belanja Desa
            @endif
        </div>
    </div>

    <div class="p-5 sm:p-8">
        <form action="{{ route('petugas.transactions.update', $transaction) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-12 gap-6">
                <!-- Tanggal Transaksi -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Tanggal Transaksi <span class="text-red-500">*</span></label>
                    <input type="date" name="date" value="{{ old('date', $transaction->date->format('Y-m-d')) }}"
                        class="input w-full border mt-2" required>
                    @error('date')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Sumber Dana (hanya untuk Pendapatan) -->
                @if($transaction->type == 'in')
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Sumber Dana <span class="text-red-500">*</span></label>
                    <input type="text" name="source" value="{{ old('source', $transaction->source) }}"
                        placeholder="Contoh: Dana Desa, PAD, Bagi Hasil Pajak" class="input w-full border mt-2"
                        required>
                    @error('source')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>
                @endif

                <!-- Kategori / Sumber Dana -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">
                        {{ $transaction->type == 'in' ? 'Kategori Pendapatan' : 'Kategori Belanja' }}
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-2">
                        <select name="category_id" class="input w-full border" required>
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ old('category_id', $transaction->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    @error('category_id')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nominal -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Nominal <span class="text-red-500">*</span></label>
                    <div class="input-group mt-2">
                        <div class="input-group-text"></div>
                        <input type="number" name="amount" value="{{ old('amount', $transaction->amount) }}" min="0"
                            step="1" placeholder="0" class="input w-full border font-bold text-lg" required>
                    </div>
                    @error('amount')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Keterangan -->
                <div class="col-span-12">
                    <label class="form-label">Keterangan / Uraian (Opsional)</label>
                    <textarea name="description" rows="5" placeholder="Jelaskan transaksi ini..."
                        class="input w-full border mt-2">{{ old('description', $transaction->description) }}</textarea>
                </div>

                <!-- Bukti Saat Ini & Upload Baru -->
                <div class="col-span-12">
                    <label class="form-label">Bukti Kwitansi / Transfer</label>
                    <div
                        class="mt-2 p-5 border-2 border-dashed border-gray-300 dark:border-dark-5 rounded-lg bg-gray-50 dark:bg-dark-5">
                        <div class="flex flex-col sm:flex-row gap-5 items-center">
                            <!-- Preview Bukti Saat Ini -->
                            <div
                                class="relative group w-40 h-40 rounded-lg overflow-hidden border border-gray-300 dark:border-dark-4 shadow-sm">
                                <img src="{{ asset('storage/' . $transaction->proof) }}" alt="Bukti transaksi"
                                    class="w-full h-full object-cover">
                                <div
                                    class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity">
                                    <i data-feather="eye" class="w-10 h-10 text-white"></i>
                                </div>
                            </div>

                            <div class="text-center sm:text-left flex-1">
                                <p class="font-medium text-gray-700 dark:text-gray-300">
                                    Bukti saat ini
                                </p>
                                <p class="text-sm text-gray-500 mt-1">
                                    Diunggah pada {{ $transaction->created_at->format('d M Y') }}
                                </p>
                                <a href="{{ asset('storage/' . $transaction->proof) }}" target="_blank"
                                    class="inline-flex items-center gap-2 mt-3 text-theme-1 hover:underline">
                                    <i data-feather="external-link" class="w-4 h-4"></i>
                                    Lihat dalam ukuran penuh
                                </a>
                            </div>
                        </div>

                        <div class="mt-5 pt-5 border-t border-gray-300 dark:border-dark-4">
                            <label for="proof-edit"
                                class="block border-2 border-dashed border-gray-400 dark:border-dark-4 rounded-lg p-6 text-center cursor-pointer hover:bg-gray-100 dark:hover:bg-dark-4 transition">
                                <i data-feather="upload-cloud" class="w-10 h-10 text-gray-400 mx-auto mb-3"></i>
                                <div class="text-gray-600 font-medium">Ganti dengan file baru (opsional)</div>
                                <div class="text-xs text-gray-500 mt-1">JPG, PNG, PDF (maks. 5MB)</div>
                            </label>
                            <input type="file" name="proof" id="proof-edit" accept="image/*,application/pdf"
                                class="hidden">
                        </div>
                    </div>
                    @error('proof')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div
                class="flex flex-col sm:flex-row justify-end items-center gap-4 mt-10 pt-8 border-t border-gray-200 dark:border-dark-5">
                <a href="{{ route('petugas.transactions.index') }}"
                    class="button w-full sm:w-auto px-8 bg-white border border-gray-300 dark:bg-dark-5 dark:border-dark-5 text-gray-700 hover:bg-gray-100 dark:hover:bg-dark-4 transition shadow-sm">
                    Batal
                </a>

                <button type="submit"
                    class="button w-full sm:w-auto px-10 {{ $transaction->type == 'in' ? 'bg-theme-9 hover:bg-theme-10' : 'bg-theme-6 hover:bg-theme-5' }} text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Info Tambahan -->
<div class="intro-y mt-5 text-xs text-gray-600 flex items-start gap-2">
    <i data-feather="info" class="w-4 h-4 mt-0.5 flex-shrink-0"></i>
    <p>Perubahan pada transaksi pending tidak akan memengaruhi saldo buku kas umum (BKU) sampai disetujui oleh Admin.
        Pastikan bukti yang diunggah jelas dan valid.</p>
</div>
@endsection
