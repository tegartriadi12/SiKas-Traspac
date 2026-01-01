@extends('layouts.main')

@section('title', 'Tambah Pengumuman')

@section('content')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium mr-auto">Tambah Pengumuman</h2>
</div>

<div class="intro-y box mt-5">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200 dark:border-dark-5">
        <h2 class="text-lg font-medium mr-auto">Form Tambah Pengumuman</h2>
        <div class="flex items-center text-primary mt-3 sm:mt-0">
            <i data-feather="plus-circle" class="w-5 h-5 mr-2"></i>
            Pengumuman Baru
        </div>
    </div>

    <!-- Form -->
    <div class="p-5 sm:p-8">
        <form action="{{ route('admin.announcements.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-12 gap-6">
                <!-- Judul -->
                <div class="col-span-12">
                    <label class="form-label">
                        Judul Pengumuman <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="input w-full border mt-2 @error('title') border-danger @enderror"
                        placeholder="Contoh: Rapat Rutin Bulanan Desa" required>
                    @error('title')
                    <div class="text-danger mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Isi Pengumuman -->
                <div class="col-span-12">
                    <label class="form-label">
                        Isi Pengumuman <span class="text-red-500">*</span>
                    </label>
                    <textarea name="content" rows="10"
                        class="input w-full border mt-2 @error('content') border-danger @enderror"
                        placeholder="Tuliskan isi pengumuman secara lengkap..." required>{{ old('content') }}</textarea>
                    @error('content')
                    <div class="text-danger mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Publikasi -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">
                        Tanggal Publikasi
                        <span class="text-slate-500 text-sm font-normal">(kosongkan jika ingin simpan sebagai
                            Draft)</span>
                    </label>
                    <input type="date" name="published_at" value="{{ old('published_at') }}"
                        class="input w-full border mt-2">
                    @error('published_at')
                    <div class="text-danger mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div
                class="flex flex-col sm:flex-row justify-end items-center gap-4 mt-10 pt-8 border-t border-gray-200 dark:border-dark-5">

                <!-- Batal -->
                <a href="{{ route('admin.announcements.index') }}"
                    class="button w-full sm:w-auto px-8 bg-white border border-gray-300 dark:bg-dark-5 dark:border-dark-5 text-gray-700 hover:bg-gray-100 dark:hover:bg-dark-4 transition shadow-sm">
                    Batal
                </a>

                <!-- Simpan -->
                <button type="submit"
                    class="button w-full sm:w-auto px-10 bg-theme-1 hover:bg-theme-9 text-white shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                    Simpan Pengumuman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
