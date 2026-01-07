@extends('layouts.admin')

@section('title','Admin Afsan - Edit Badges')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Edit Badge</h1>
            <p class="text-sm text-gray-300">Perbarui data badge.</p>
        </div>
        <a href="{{ route('admin.badges.index') }}"
           class="px-5 py-2 rounded-lg bg-slate-700/60 hover:bg-slate-700 text-white font-medium">
            Kembali
        </a>
    </div>

    <div class="bg-slate-800/60 rounded-2xl p-6 border border-slate-700">
        <form action="{{ route('admin.badges.update', $badge->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <label class="block text-sm text-gray-200 mb-2">Title</label>
                <input type="text" name="title" value="{{ old('title', $badge->title) }}"
                       class="w-full rounded-lg bg-slate-900/40 border border-slate-600 text-white px-4 py-2"
                       placeholder="Contoh: Konsisten 7 Hari" required>
                @error('title') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm text-gray-200 mb-2">Description</label>
                <input type="text" name="description" value="{{ old('description', $badge->description) }}"
                       class="w-full rounded-lg bg-slate-900/40 border border-slate-600 text-white px-4 py-2"
                       placeholder="Contoh: Berhasil workout 7 hari berturut-turut" required>
                @error('description') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Icon --}}
            <div>
                <label class="block text-sm text-gray-200 mb-2">Icon</label>

                @if($badge->icon)
                    <div class="flex items-center gap-3 mb-3">
                        <img src="{{ asset('storage/'.$badge->icon) }}" alt="icon" class="w-14 h-14 rounded-lg object-cover border border-slate-600">
                        <span class="text-sm text-gray-300">Icon saat ini</span>
                    </div>
                @endif

                <input type="file" name="icon"
                       class="w-full rounded-lg bg-slate-900/40 border border-slate-600 text-white px-4 py-2">
                <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengganti icon.</p>
                @error('icon') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="px-6 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-500">
                    Update Badge
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
