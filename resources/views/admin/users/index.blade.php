@extends('layouts.main')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="col-span-12 mt-8">

    <!-- HEADER -->
    <div class="intro-y flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h2 class="text-lg font-medium flex items-center gap-2">
            <i data-feather="users" class="w-5 h-5"></i>
            Manajemen Pengguna
        </h2>

        <a href="{{ route('admin.users.create') }}"
            class="button bg-theme-1 text-white flex items-center gap-2 shadow hover:shadow-lg transition">
            <i data-feather="plus"></i>
            Tambah User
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

    <!-- TABLE -->
    <div class="intro-y box mt-5">
        <div class="overflow-x-auto">
            <table class="table table-report">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Email</th>
                        <th class="text-center">Role</th>
                        <th>Dibuat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <!-- USER -->
                        <td>
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-full bg-theme-1/10 flex items-center justify-center font-semibold text-theme-1">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="font-medium">{{ $user->name }}</div>
                                </div>
                            </div>
                        </td>

                        <!-- EMAIL -->
                        <td>{{ $user->email }}</td>

                        <!-- ROLE -->
                        <td class="text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $user->role === 'admin' ? 'bg-theme-1 text-white' :
                                   ($user->role === 'petugas' ? 'bg-theme-9 text-white' :
                                   'bg-gray-200 text-gray-700') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <!-- CREATED -->
                        <td>
                            <span class="text-sm">
                                {{ $user->created_at->format('d M Y') }}
                            </span>
                        </td>

                        <!-- ACTION -->
                        <td class="text-center">
                            <div class="flex justify-center gap-3">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                    class="flex items-center gap-1 text-theme-1 hover:underline">
                                    <i data-feather="edit" class="w-4 h-4"></i> Edit
                                </a>

                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="flex items-center gap-1 text-theme-6 hover:underline">
                                        <i data-feather="trash-2" class="w-4 h-4"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-10 text-gray-500">
                            <i data-feather="users" class="w-10 h-10 mx-auto mb-3"></i>
                            Belum ada user terdaftar
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-5 border-t">
            <div class="text-sm text-gray-600">
                Menampilkan
                <span class="font-medium">{{ $users->firstItem() }}</span>
                –
                <span class="font-medium">{{ $users->lastItem() }}</span>
                dari
                <span class="font-medium">{{ $users->total() }}</span>
                data
            </div>

            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
