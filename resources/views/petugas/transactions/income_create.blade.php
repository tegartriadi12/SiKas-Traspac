@extends('layouts.main')

@section('title', 'Input Pendapatan')

@section('content')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium mr-auto">
        Input Pendapatan Baru
    </h2>
</div>

<!-- BEGIN: Form Layout -->
<div class="intro-y box mt-5">
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200 dark:border-dark-5">
        <h2 class="text-lg font-medium mr-auto">
            Form Pendapatan
        </h2>
        <div class="flex items-center text-theme-9">
            <i data-feather="arrow-down-circle" class="w-5 h-5 mr-2"></i>
            Transaksi Pemasukan
        </div>
    </div>

    <div class="p-5 sm:p-8">
        <form action="{{ route('petugas.income.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-12 gap-6">
                <!-- Tanggal Transaksi -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Tanggal Transaksi <span class="text-red-500">*</span></label>
                    <input type="date" name="date" value="{{ old('date') }}" class="input w-full border mt-2" required>
                    @error('date')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Sumber Dana -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Sumber Dana <span class="text-red-500">*</span></label>
                    <input type="text" name="source" value="{{ old('source') }}"
                        placeholder="Contoh: Dana Desa, PAD, Bagi Hasil Pajak" class="input w-full border mt-2"
                        required>
                    @error('source')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kategori -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                    <div class="mt-2">
                        <select name="category_id" class="input w-full border" required>
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
                        <input type="number" name="amount" value="{{ old('amount') }}" min="0" step="1" placeholder="0"
                            class="input w-full border" required>
                    </div>
                    @error('amount')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Keterangan -->
                <div class="col-span-12">
                    <label class="form-label">Keterangan (Opsional)</label>
                    <textarea name="description" rows="4" placeholder="Jelaskan transaksi ini..."
                        class="input w-full border mt-2">{{ old('description') }}</textarea>
                </div>

                <!-- Bukti Transfer / Dokumen -->
                <div class="col-span-12">
                    <label class="form-label">Bukti Transfer / Dokumen <span class="text-red-500">*</span></label>
                    <div class="mt-2">
                        <label for="proof-upload"
                            class="block border-2 border-dashed border-gray-300 dark:border-dark-5 rounded-md p-6 text-center cursor-pointer hover:bg-gray-50 dark:hover:bg-dark-5 transition">
                            <i data-feather="upload-cloud" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
                            <div class="text-gray-600 font-medium">Klik untuk upload bukti</div>
                            <div class="text-xs text-gray-500 mt-1">JPG, PNG, PDF (maks. 5MB)</div>
                        </label>
                        <input type="file" name="proof" id="proof-upload" accept="image/*,application/pdf"
                            class="hidden" required>
                    </div>
                    @error('proof')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div
                class="flex flex-col sm:flex-row justify-end items-center gap-4 mt-10 pt-8 border-t border-gray-200 dark:border-dark-5">
                <!-- Tombol Batal -->
                <button type="button" onclick="history.back()"
                    class="button w-full sm:w-auto px-8 bg-white border border-gray-300 dark:bg-dark-5 dark:border-dark-5 text-gray-700 hover:bg-gray-100 dark:hover:bg-dark-4 transition shadow-sm">
                    Batal
                </button>

                <!-- Tombol Simpan -->
                <button type="submit"
                    class="button bg-theme-1 text-white flex items-center gap-2 shadow-md hover:shadow-lg transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
<!-- END: Form Layout -->
@endsection
