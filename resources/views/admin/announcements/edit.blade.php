@extends('layouts.main')

@section('title', 'Edit Pengumuman')

@section('content')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium mr-auto">Edit Pengumuman</h2>
</div>

<div class="intro-y box mt-5">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200 dark:border-dark-5">
        <h2 class="text-lg font-medium mr-auto">Form Edit Pengumuman</h2>
        <div class="flex items-center text-primary mt-3 sm:mt-0">
            <i data-feather="edit-3" class="w-5 h-5 mr-2"></i>
            Update Data
        </div>
    </div>

    <!-- Form -->
    <div class="p-5 sm:p-8">
        <form action="{{ route('admin.announcements.update', $announcement) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-12 gap-6">
                <!-- Judul -->
                <div class="col-span-12">
                    <label class="form-label">
                        Judul Pengumuman <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" value="{{ old('title', $announcement->title) }}"
                        class="input w-full border mt-2 @error('title') border-danger @enderror" required>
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
                        required>{{ old('content', $announcement->content) }}</textarea>
                    @error('content')
                    <div class="text-danger mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tanggal Publikasi -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">
                        Tanggal Publikasi
                        <span class="text-slate-500 text-sm font-normal">(kosongkan untuk jadikan Draft)</span>
                    </label>
                    <input type="date" name="published_at"
                        value="{{ old('published_at', $announcement->published_at?->format('Y-m-d')) }}"
                        class="input w-full border mt-2">
                    @error('published_at')
                    <div class="text-danger mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status Saat Ini -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Status Saat Ini</label>
                    <div class="mt-2 px-4 py-3 rounded-lg bg-slate-100 dark:bg-darkmode-600">
                        @if($announcement->published_at)
                        <span class="inline-flex items-center text-green-800 dark:text-green-300 font-medium">
                            <i data-feather="check-circle" class="w-5 h-5 mr-2"></i>
                            Published (sejak {{ $announcement->published_at->format('d M Y') }})
                        </span>
                        @else
                        <span class="inline-flex items-center text-amber-800 dark:text-amber-300 font-medium">
                            <i data-feather="clock" class="w-5 h-5 mr-2"></i>
                            Draft
                        </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Button aksi -->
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
                    Simpan Pengumuman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
