@extends('layouts.main')

@section('title', 'Edit Kategori')

@section('content')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium mr-auto">
        Edit Kategori: {{ $category->name }}
    </h2>
</div>

<div class="intro-y box mt-5">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200 dark:border-dark-5">
        <h2 class="text-lg font-medium mr-auto">Form Edit Kategori</h2>
        <div class="flex items-center text-primary mt-3 sm:mt-0">
            <i data-feather="edit-3" class="w-5 h-5 mr-2"></i>
            Update Data
        </div>
    </div>

    <!-- Form -->
    <div class="p-5 sm:p-8">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-12 gap-6">

                <!-- Nama Kategori -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}"
                        class="input w-full border mt-2" required>
                    @error('name')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Slug -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Slug</label>
                    <input type="text" class="input w-full border mt-2 bg-slate-100 cursor-not-allowed"
                        value="{{ $category->slug }}" disabled>
                </div>

                <!-- Deskripsi -->
                <div class="col-span-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="4"
                        class="input w-full border mt-2">{{ old('description', $category->description) }}</textarea>
                    @error('description')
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
@endsection
