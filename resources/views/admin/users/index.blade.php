@extends('layouts.admin')

@section('title','Admin Afsan - Kelola User')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-xl font-semibold">Kelola User</h1>
    <a href="{{ route('admin.users.create') }}"
       class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah User
    </a>
</div>

<div class="bg-slate-800 rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-700 text-slate-300">
            <tr>
                <th class="px-4 py-3 text-left">No</th>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-center">Role</th>
                <th class="px-4 py-3 text-center">Tanggal Daftar</th>
                <th class="px-4 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $index => $user)
                <tr class="border-t border-slate-700 hover:bg-slate-700/40">
                    <td class="px-4 py-3">{{ $index + 1 }}</td>
                    <td class="px-4 py-3 font-medium">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-slate-400">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $user->role === 'admin'
                                ? 'bg-yellow-500/20 text-yellow-400'
                                : 'bg-blue-500/20 text-blue-400' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        {{ $user->created_at->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3 text-center space-x-2">
                        <a href="{{ route('admin.users.show',$user) }}"
                           class="text-sky-400 hover:text-sky-300">
                            <i class="bi bi-eye"></i>
                        </a>

                        <a href="{{ route('admin.users.edit',$user) }}"
                           class="text-yellow-400 hover:text-yellow-300">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="{{ route('admin.users.destroy',$user) }}"
                              method="POST"
                              class="inline js-confirm-form"
                              data-title="Hapus user ini?"
                              data-text="User akan dihapus permanen dan tidak bisa dikembalikan."
                              data-icon="warning"
                              data-confirm-text="Ya, hapus">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-300">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-6 text-slate-400">
                        Tidak ada user
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
