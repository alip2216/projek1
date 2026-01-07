@extends('layouts.admin')

@section('title','Admin Afsan - Manajemen Badges')

@section('content')
<div class="space-y-6">
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Manajemen Badges</h1>
            <p class="text-sm text-slate-300 mt-1">Kelola badge untuk user.</p>
        </div>
        <a href="{{ route('admin.badges.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">
            <i class="bi bi-plus-circle me-1"></i> Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 text-emerald-200 px-4 py-3">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-2xl border border-white/10 bg-white/5 overflow-hidden">
        <table class="w-full text-sm text-slate-200">
            <thead class="bg-white/5">
                <tr>
                    <th class="text-left p-4">Icon</th>
                    <th class="text-left p-4">Title</th>
                    <th class="text-left p-4">Description</th>
                    <th class="text-left p-4">Dibuat</th>
                    <th class="text-right p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($badges as $badge)
                    <tr class="border-t border-white/10">
                        <td class="p-4">
                            @if($badge->icon)
                                <img src="{{ asset('storage/'.$badge->icon) }}" class="h-10 w-10 rounded-lg object-cover" />
                            @else
                                <div class="h-10 w-10 rounded-lg bg-white/10"></div>
                            @endif
                        </td>
                        <td class="p-4 font-semibold">{{ $badge->title }}</td>
                        <td class="p-4 text-slate-300">{{ $badge->description }}</td>
                        <td class="p-4 text-slate-300">{{ $badge->created_at?->format('Y-m-d H:i') }}</td>
                        <td class="p-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.badges.edit', $badge) }}"
                                   class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white">Edit</a>

                                <form action="{{ route('admin.badges.destroy', $badge) }}" method="POST"
                                      onsubmit="return confirm('Hapus badge ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-400">Belum ada badge.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $badges->links() }}</div>
</div>
@endsection
