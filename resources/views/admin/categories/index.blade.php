@extends('layouts.main')

@section('title', 'Kategori Keuangan')

@section('content')
<div class="col-span-12 mt-8">
    <!-- Header -->
    <div class="intro-y flex items-center justify-between">
        <h2 class="text-lg font-medium flex items-center gap-2">
            <i data-feather="layers" class="w-5 h-5"></i>
            Kategori Keuangan
        </h2>

        <a href="{{ route('admin.categories.create') }}"
            class="button bg-theme-1 text-white flex items-center gap-2 shadow-md hover:shadow-lg transition">
            <i data-feather="plus"></i>
            Tambah Kategori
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

    <!-- Table -->
    <div class="intro-y box mt-5">
        <div class="overflow-x-auto">
            <table class="table table-report mt-2">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap">Kategori</th>
                        <th class="whitespace-nowrap">Slug</th>
                        <th class="whitespace-nowrap">Deskripsi</th>
                        <th class="text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                    <tr class="hover:bg-gray-50 transition">
                        <!-- Nama -->
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-theme-1/10 flex items-center justify-center">
                                    <i data-feather="tag" class="w-4 h-4 text-theme-1"></i>
                                </div>
                                <span class="font-medium">{{ $category->name }}</span>
                            </div>
                        </td>

                        <!-- Slug -->
                        <td>
                            <span class="px-2 py-1 rounded bg-gray-100 text-xs font-mono text-gray-600">
                                {{ $category->slug }}
                            </span>
                        </td>

                        <!-- Deskripsi -->
                        <td class="text-gray-600">
                            {{ Str::limit($category->description, 50) ?? '-' }}
                        </td>

                        <!-- Aksi -->
                        <td class="text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                    class="flex items-center gap-1 text-theme-1 hover:underline">
                                    <i data-feather="edit" class="w-4 h-4"></i>
                                    Edit
                                </a>

                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="flex items-center gap-1 text-theme-6 hover:underline">
                                        <i data-feather="trash-2" class="w-4 h-4"></i>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <!-- Empty State -->
                    <tr>
                        <td colspan="4" class="text-center py-10 text-gray-500">
                            <i data-feather="folder" class="w-10 h-10 mx-auto mb-3"></i>
                            <div>Belum ada kategori</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="p-5">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
