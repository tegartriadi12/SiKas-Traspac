@extends('layouts.main')

@section('title', 'Pengaturan Aplikasi')

@section('content')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium mr-auto">
        Pengaturan Aplikasi & Desa
    </h2>
</div>

@if(session('success'))
<div class="intro-y mt-6">
    <div
        class="flex items-center gap-4 p-5 rounded-xl bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 shadow-lg">
        <div
            class="flex-shrink-0 w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center shadow-md">
            <i data-feather="check" class="w-6 h-6"></i>
        </div>
        <p class="text-green-800 dark:text-green-200 font-medium">
            {{ session('success') }}
        </p>
    </div>
</div>
@endif

{{-- Form Box --}}
<div class="intro-y box mt-5">
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
        <h2 class="text-lg font-medium mr-auto">
            Formulir Pengaturan Umum
        </h2>
        <div class="flex items-center text-primary">
            <i data-feather="settings" class="w-5 h-5 mr-2"></i>
            Konfigurasi Aplikasi
        </div>
    </div>

    <div class="p-5 sm:p-10">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-12 gap-6">

                {{-- Nama Aplikasi --}}
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Nama Aplikasi <span class="text-red-500">*</span></label>
                    <input type="text" name="app_name" value="{{ old('app_name', $setting->app_name) }}"
                        class="intro-x input w-full border mt-2 @error('app_name') border-danger @enderror"
                        placeholder="Contoh: SIDesa - Sistem Informasi Desa" required>
                    @error('app_name')
                    <div class="text-danger mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tagline --}}
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Tagline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}"
                        class="intro-x input w-full border mt-2" placeholder="Contoh: Melayani Dengan Hati">
                </div>

                {{-- Nama Desa --}}
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Nama Desa <span class="text-red-500">*</span></label>
                    <input type="text" name="village_name" value="{{ old('village_name', $setting->village_name) }}"
                        class="intro-x input w-full border mt-2 @error('village_name') border-danger @enderror"
                        required>
                    @error('village_name')
                    <div class="text-danger mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kecamatan --}}
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Kecamatan</label>
                    <input type="text" name="district" value="{{ old('district', $setting->district) }}"
                        class="intro-x input w-full border mt-2" placeholder="Contoh: Kecamatan Sukamaju">
                </div>

                {{-- Telepon --}}
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Nomor Telepon</label>
                    <div class="input-group mt-2">
                        <div class="input-group-text"></div>
                        <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}"
                            class="input w-full border" placeholder="85123456789">
                    </div>
                </div>

                {{-- Alamat Desa --}}
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">Alamat Lengkap Desa</label>
                    <textarea name="address" rows="4" class="intro-x input w-full border mt-2"
                        placeholder="Jl. Raya Desa No. XX, RT/RW, Kode Pos">{{ old('address', $setting->address) }}</textarea>
                </div>

                {{-- Logo Desa --}}
                <div class="col-span-12">
                    <label class="form-label">Logo Desa</label>
                    <div
                        class="mt-4 p-6 border-2 border-dashed border-slate-300 dark:border-darkmode-400 rounded-xl bg-slate-50 dark:bg-darkmode-700">

                        {{-- Preview Logo Saat Ini --}}
                        @if($setting->logo)
                        <div class="flex flex-col sm:flex-row items-center gap-6 mb-6">
                            <div
                                class="relative group w-48 h-48 rounded-xl overflow-hidden border-2 border-slate-200 dark:border-darkmode-600 shadow-lg">
                                <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Desa Saat Ini"
                                    class="w-full h-full object-contain bg-white p-4">
                                <div
                                    class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity rounded-xl">
                                    <i data-feather="eye" class="w-12 h-12 text-white"></i>
                                </div>
                            </div>

                            <div class="text-center sm:text-left">
                                <p class="font-semibold text-slate-700 dark:text-slate-200">Logo saat ini</p>
                                <p class="text-sm text-slate-500 mt-1">
                                    Ukuran maksimal 2MB (PNG/JPG disarankan)
                                </p>
                                <a href="{{ asset('storage/' . $setting->logo) }}" target="_blank"
                                    class="inline-flex items-center gap-2 mt-4 text-primary hover:underline font-medium">
                                    <i data-feather="external-link" class="w-4 h-4"></i>
                                    Lihat ukuran penuh
                                </a>
                            </div>
                        </div>
                        @else
                        <div class="text-center py-8 text-slate-500">
                            <i data-feather="image" class="w-16 h-16 mx-auto mb-3 opacity-50"></i>
                            <p>Belum ada logo yang diunggah</p>
                        </div>
                        @endif

                        {{-- Upload Baru --}}
                        <div class="mt-6 pt-6 border-t border-slate-300 dark:border-darkmode-400">
                            <label for="logo-upload"
                                class="block border-2 border-dashed border-slate-400 dark:border-darkmode-500 rounded-lg p-8 text-center cursor-pointer hover:bg-slate-100 dark:hover:bg-darkmode-600 transition">
                                <i data-feather="upload-cloud" class="w-12 h-12 text-slate-400 mx-auto mb-4"></i>
                                <div class="text-slate-600 dark:text-slate-300 font-medium">
                                    Klik untuk unggah logo baru (opsional)
                                </div>
                                <div class="text-xs text-slate-500 mt-2">
                                    Format: PNG, JPG • Maksimal 2MB • Disarankan ukuran 512x512 px
                                </div>
                            </label>
                            <input type="file" name="logo" id="logo-upload" accept="image/png,image/jpeg"
                                class="hidden">
                        </div>
                    </div>

                    @error('logo')
                    <div class="text-danger mt-3 text-sm">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- Tombol Aksi --}}
            <div
                class="flex flex-col sm:flex-row justify-end items-center gap-4 mt-10 pt-8 border-t border-gray-200 dark:border-dark-5">
                {{-- Tombol Batal --}}
                <button type="button" onclick="history.back()"
                    class="button w-full sm:w-auto px-8 bg-white border border-gray-300 dark:bg-dark-5 dark:border-dark-5 text-gray-700 hover:bg-gray-100 dark:hover:bg-dark-4 transition shadow-sm">
                    Batal
                </button>

                {{-- Tombol Simpan - Warna BIRU TETAP (tanpa perubahan warna saat hover) --}}
                <button type="submit"
                    class="button bg-theme-1 text-white flex items-center gap-2 shadow-md hover:shadow-lg transition">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Info Tambahan --}}
<div class="intro-y mt-6 text-sm text-slate-600 dark:text-slate-400 flex items-start gap-3">
    <i data-feather="info" class="w-5 h-5 mt-0.5 flex-shrink-0"></i>
    <p>
        Pengaturan ini akan digunakan di seluruh aplikasi, seperti pada header, footer, laporan PDF, dan metadata situs.
        Pastikan informasi yang diisi akurat dan logo memiliki latar belakang transparan untuk hasil terbaik.
    </p>
</div>
@endsection
