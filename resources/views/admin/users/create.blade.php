@extends('layouts.admin')

@section('title','Admin Afsan - Tambah User')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-100">Tambah User</h1>
            <p class="text-sm text-slate-400 mt-1">Buat akun user baru untuk sistem.</p>
        </div>
        
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white">
            Kembali
        </a>
    </div>

    {{-- Error --}}
    @if ($errors->any())
        <div class="bg-red-900/30 border border-red-700/40 text-red-200 p-4 rounded-xl">
            <div class="font-semibold mb-2">Terjadi kesalahan:</div>
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="bg-slate-800/70 border border-slate-700/60 rounded-2xl overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-700/60">
            <div class="text-sm font-semibold text-slate-200">Form Tambah User</div>
            <div class="text-xs text-slate-400 mt-1">Lengkapi data di bawah, lalu simpan.</div>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-5">
            @csrf

            {{-- Nama --}}
            <div>
                <label class="text-sm text-slate-300">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full mt-2 bg-slate-900/40 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-600/40"
                       placeholder="Nama user" required>
            </div>

            {{-- Email + Role --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-slate-300">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full mt-2 bg-slate-900/40 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-600/40"
                           placeholder="email@example.com" required>
                </div>

                <div>
                    <label class="text-sm text-slate-300">Role</label>
                    <select name="role"
                            class="w-full mt-2 bg-slate-900/40 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-emerald-600/40"
                            required>
                        <option value="user" {{ old('role','user') === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
            </div>

            {{-- Password + Konfirmasi --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-slate-300">Password</label>
                    <input type="password" name="password"
                           class="w-full mt-2 bg-slate-900/40 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-600/40"
                           placeholder="Minimal 8 karakter" required>
                </div>

                <div>
                    <label class="text-sm text-slate-300">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full mt-2 bg-slate-900/40 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-600/40"
                           placeholder="Ulangi password" required>
                </div>
            </div>

            {{-- Actions --}}
            <div class="pt-2 flex flex-col sm:flex-row gap-2 sm:justify-end">
                <button type="submit"
                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
