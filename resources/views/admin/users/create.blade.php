@extends('layouts.main')

@section('title', 'Tambah User')

@section('content')
<div class="intro-y flex items-center mt-8">
    <h2 class="text-lg font-medium mr-auto">
        Tambah User Baru
    </h2>
</div>

<!-- BEGIN: Form Layout -->
<div class="intro-y box mt-5">
    <div class="flex flex-col sm:flex-row items-center p-5 border-b border-gray-200 dark:border-dark-5">
        <h2 class="text-lg font-medium mr-auto">
            Form User
        </h2>
        <div class="flex items-center text-theme-1">
            <i data-feather="user-plus" class="w-5 h-5 mr-2"></i>
            Registrasi Akun
        </div>
    </div>

    <div class="p-5 sm:p-8">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-12 gap-6">

                <!-- Nama Lengkap -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" class="input w-full border mt-2"
                        placeholder="Masukkan nama lengkap" required>
                    @error('name')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <div class="input-group mt-2">
                        <div class="input-group-text"></div>
                        <input type="email" name="email" value="{{ old('email') }}" class="input w-full border"
                            placeholder="email@contoh.com" required>
                    </div>
                    @error('email')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Role -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">
                        Role / Jabatan <span class="text-red-500">*</span>
                    </label>
                    <select name="role" class="input w-full border mt-2" required>
                        <option value="">Pilih role</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                        <option value="warga" {{ old('role') == 'warga' ? 'selected' : '' }}>Warga</option>
                    </select>
                    @error('role')
                    <div class="text-theme-6 mt-2 text-sm">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="col-span-12 md:col-span-6">
                    <label class="form-label">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <div class="relative mt-2">
                        <input type="password" name="password" id="password-field" class="input w-full border pr-12"
                            placeholder="Masukkan password" required>
                    </div>
                    @error('password')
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
