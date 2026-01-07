@extends('layouts.admin')

@section('title','Admin Afsan - Detail User')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Detail User</h1>
            <p class="text-sm text-slate-300 mt-1">Kelola informasi akun, data kesehatan, dan badges user.</p>
        </div>
        <a href="{{ route('admin.users.index') }}"
           class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/15 text-white">
            ← Kembali
        </a>
    </div>

    {{-- Info Cards --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Informasi Akun --}}
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-sm font-semibold text-slate-200 mb-4">Informasi Akun</h2>

            <div class="space-y-2 text-slate-200">
                <div><span class="text-slate-400">Nama:</span> <span class="font-semibold">{{ $user->name }}</span></div>
                <div><span class="text-slate-400">Email:</span> <span class="font-semibold">{{ $user->email }}</span></div>
                <div class="flex items-center gap-2">
                    <span class="text-slate-400">Role:</span>
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                        {{ $user->role === 'admin' ? 'bg-yellow-500/20 text-yellow-200' : 'bg-sky-500/20 text-sky-200' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>
                <div><span class="text-slate-400">Daftar:</span> <span class="font-semibold">{{ $user->created_at->format('d M Y') }}</span></div>
                <div>
                    <span class="text-slate-400">Login Terakhir:</span>
                    <span class="font-semibold">
                        {{ $user->last_login ? $user->last_login->format('d M Y H:i') : '-' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Data Kesehatan --}}
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <h2 class="text-sm font-semibold text-slate-200 mb-4">Data Kesehatan</h2>

            <div class="space-y-2 text-slate-200">
                <div><span class="text-slate-400">BMI:</span> <span class="font-semibold">{{ $latestBmi?->bmi ?? '-' }}</span></div>
                <div><span class="text-slate-400">Tinggi:</span> <span class="font-semibold">{{ $latestBmi?->height ? $latestBmi->height.' cm' : '-' }}</span></div>
                <div><span class="text-slate-400">Berat:</span> <span class="font-semibold">{{ $latestBmi?->weight ? $latestBmi->weight.' kg' : '-' }}</span></div>
                <div><span class="text-slate-400">Status:</span> <span class="font-semibold">{{ $latestBmi?->status ?? '-' }}</span></div>
            </div>
        </div>
    </div>

    {{-- Badges --}}
    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
        <div class="mb-4">
            <h2 class="text-sm font-semibold text-slate-200">Badges</h2>
            <p class="text-xs text-slate-400 mt-1">Berikan badge ke user, atau hapus badge yang sudah diberikan.</p>
        </div>

        {{-- Assign Badge --}}
        <form method="POST" action="{{ route('admin.users.badges.give', $user->id) }}"
              class="grid grid-cols-1 lg:grid-cols-3 gap-3 items-end mb-6">
            @csrf

            <div class="lg:col-span-2">
                <label class="block text-sm text-slate-200 mb-2">Pilih Badge</label>
                <select name="badge_id" required
                        class="w-full rounded-lg bg-white/5 border border-white/10 text-white px-4 py-2">
                    <option value="">-- Pilih Badge --</option>
                    @foreach($allBadges as $b)
                        <option value="{{ $b->id }}">{{ $b->title }}</option>
                    @endforeach
                </select>
                @error('badge_id')
                    <div class="text-red-300 text-sm mt-2">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit"
                    class="w-full px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold">
                + Tambah Badge
            </button>
        </form>

        {{-- List Badge user --}}
        @if($user->badges->count())
            <div class="overflow-hidden rounded-xl border border-white/10">
                <table class="w-full text-sm text-slate-200">
                    <thead class="bg-white/5">
                        <tr>
                            <th class="text-left p-4" style="width:90px;">Icon</th>
                            <th class="text-left p-4">Title</th>
                            <th class="text-left p-4">Description</th>
                            <th class="text-left p-4" style="width:180px;">Didapat</th>
                            <th class="text-right p-4" style="width:120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user->badges as $badge)
                            <tr class="border-t border-white/10">
                                <td class="p-4">
                                    <img src="{{ asset('storage/'.$badge->icon) }}"
                                         alt="{{ $badge->title }}"
                                         class="h-12 w-12 rounded-xl object-cover border border-white/10">
                                </td>
                                <td class="p-4 font-semibold">{{ $badge->title }}</td>
                                <td class="p-4 text-slate-300">{{ $badge->description }}</td>
                                <td class="p-4 text-slate-300">
                                    {{ $badge->pivot?->earned_at ? \Carbon\Carbon::parse($badge->pivot->earned_at)->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="p-4">
                                    <div class="flex justify-end">
                                        <form method="POST"
                                              action="{{ route('admin.users.badges.remove', $user->id) }}"
                                              onsubmit="return confirm('Hapus badge ini dari user?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="badge_id" value="{{ $badge->id }}">
                                            <button class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-500 text-white">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-slate-300">User ini belum punya badge.</div>
        @endif
    </div>

</div>
@endsection
