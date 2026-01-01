@extends('layouts.main')

@section('title', 'Pengumuman Publik')

@section('content')
<div class="col-span-12 mt-8">
    <!-- Header -->
    <div class="intro-y flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center gap-3">
            <i data-feather="megaphone" class="w-6 h-6 text-primary"></i>
            Pengumuman Publik
        </h2>

        <a href="{{ route('admin.announcements.create') }}"
            class="button bg-theme-1 text-white flex items-center gap-2 shadow-md hover:shadow-lg transition">
            <i data-feather="plus"></i>
            Tambah Pengumuman
        </a>
    </div>

    <!-- SUCCESS -->
    @if(session('success'))
    <div class="intro-y mt-5">
        <div class="alert alert-success show flex items-center">
            <i data-feather="check-circle" class="w-5 h-5 mr-3"></i>
            {{ session('success') }}
        </div>
    </div>
    @endif

    <!-- Table Card -->
    <div class="intro-y mt-8">
        <div class="box rounded-2xl overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="table table-report w-full">
                    <thead>
                        <tr
                            class="bg-gradient-to-r from-primary/5 to-secondary/5 dark:from-primary/10 dark:to-secondary/10">
                            <th
                                class="whitespace-nowrap py-4 px-6 text-left text-sm font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                                Judul Pengumuman
                            </th>
                            <th
                                class="whitespace-nowrap py-4 px-6 text-left text-sm font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                                Status
                            </th>
                            <th
                                class="whitespace-nowrap py-4 px-6 text-left text-sm font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                                Dibuat Pada
                            </th>
                            <th
                                class="whitespace-nowrap py-4 px-6 text-center text-sm font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 dark:divide-darkmode-400">
                        @forelse($announcements as $ann)
                        <tr class="hover:bg-slate-50 dark:hover:bg-darkmode-700/50 transition-all duration-200">
                            <!-- Judul -->
                            <td class="py-5 px-6">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                        <i data-feather="volume-2" class="w-5 h-5 text-primary"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-slate-900 dark:text-white">
                                            {{ $ann->title }}
                                        </div>
                                        @if($ann->excerpt)
                                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1 line-clamp-1">
                                            {{ Str::limit($ann->excerpt, 80) }}
                                        </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="py-5 px-6">
                                @if($ann->published_at)
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300">
                                    <i data-feather="check-circle" class="w-4 h-4"></i>
                                    Published
                                </span>
                                @else
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-300">
                                    <i data-feather="clock" class="w-4 h-4"></i>
                                    Draft
                                </span>
                                @endif
                            </td>

                            <!-- Tanggal Dibuat -->
                            <td class="py-5 px-6">
                                <div class="flex items-center gap-4">
                                    <!-- Detail Tahun & Jam -->
                                    <div class="flex flex-col">
                                        <div class="font-semibold text-slate-900 dark:text-white">
                                            {{ $ann->created_at->format('d F Y') }}
                                        </div>
                                        <div class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                                            Pukul {{ $ann->created_at->format('H:i') }} WIB
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Aksi -->
                            <td class="text-center py-5 px-6">
                                <div class="flex justify-center gap-4">
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('admin.announcements.edit', $ann) }}"
                                        class="flex items-center gap-1.5 text-theme-1 hover:underline font-medium transition">
                                        <i data-feather="edit" class="w-4 h-4"></i>
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('admin.announcements.destroy', $ann) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="flex items-center gap-1 text-theme-6 hover:underline">
                                            <i data-feather="trash-2" class="w-4 h-4"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-16">
                                <div class="flex flex-col items-center text-slate-500 dark:text-slate-400">
                                    <i data-feather="megaphone" class="w-16 h-16 mb-4 opacity-50"></i>
                                    <p class="text-lg font-medium">Belum ada pengumuman</p>
                                    <p class="text-sm mt-2">Mulai dengan membuat pengumuman resmi desa</p>
                                    <a href="{{ route('admin.announcements.create') }}"
                                        class="mt-5 inline-flex items-center text-primary hover:underline font-medium">
                                        <i data-feather="plus-circle" class="w-5 h-5 mr-2"></i>
                                        Buat Pengumuman Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                @if($announcements->hasPages())
                <div
                    class="px-6 py-4 border-t border-slate-200 dark:border-darkmode-400 bg-slate-50 dark:bg-darkmode-700/50">
                    {{ $announcements->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
