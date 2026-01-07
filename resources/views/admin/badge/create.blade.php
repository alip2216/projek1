@extends('layouts.admin')
@section('title','Admin Afsan - Tambah Badge')

@section('content')
<div class="space-y-6">
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Tambah Badge</h1>
            <p class="text-sm text-slate-300 mt-1">Buat badge baru.</p>
        </div>
        <a href="{{ route('admin.badges.index') }}"
           class="px-5 py-2 rounded-lg bg-slate-700/60 hover:bg-slate-700 text-white font-medium">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 text-red-200 px-4 py-3">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.badges.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div class="rounded-2xl border border-white/10 bg-white/5 p-5 space-y-4">
            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-2">Title</label>
                <input name="title" value="{{ old('title') }}"
                       class="w-full rounded-lg border border-white/10 bg-white/5 text-white px-4 py-3"
                       placeholder="Contoh: Konsisten 7 Hari">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-2">Description</label>
                <input name="description" value="{{ old('description') }}"
                       class="w-full rounded-lg border border-white/10 bg-white/5 text-white px-4 py-3"
                       placeholder="Contoh: Berhasil workout 7 hari berturut-turut">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-200 mb-2">Icon</label>
                <input type="file" name="icon" accept="image/*"
                       class="block w-full text-sm text-slate-200 rounded-lg border border-white/10 bg-white/5 p-2">
            </div>

            <div class="flex justify-end">
                <button class="px-6 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-medium">
                    Simpan Badge
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
