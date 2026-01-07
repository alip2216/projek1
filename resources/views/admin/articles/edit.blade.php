@extends('layouts.admin')

@section('title', 'Admin Afsan - Edit Artikel')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">Edit Artikel</h1>
            <p class="text-sm text-slate-300 mt-1">
                Perbarui judul, thumbnail, dan konten artikel.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.articles.index') }}"
               class="px-5 py-2 rounded-lg bg-slate-700/60 hover:bg-slate-700 text-white font-medium">
                Kembali
            </a>
        </div>
    </div>

    {{-- Error global --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-500/30 bg-red-500/10 text-red-200 px-4 py-3">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form id="articleEditForm"
          action="{{ route('admin.articles.update', $article) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Thumbnail Card --}}
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                <div class="text-slate-200 font-semibold">Thumbnail</div>
                <p class="text-xs text-slate-400 mt-1">Format: jpg/png/webp, max 2MB</p>

                <div class="mt-4">
                    <input type="file" name="thumbnail"
                           class="block w-full text-sm text-slate-200
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-lg file:border-0
                                  file:bg-emerald-600 file:text-white
                                  hover:file:bg-emerald-500
                                  rounded-lg border border-white/10 bg-white/5 p-2">
                    @error('thumbnail') <small class="text-red-300">{{ $message }}</small> @enderror
                </div>

                <div class="mt-4 rounded-2xl border border-white/10 bg-white/5 overflow-hidden">
                    @if($article->thumbnail)
                        <img src="{{ asset('storage/'.$article->thumbnail) }}"
                             alt="{{ $article->title }}"
                             class="w-full h-56 object-cover">
                    @else
                        <div class="w-full h-56 flex items-center justify-center text-slate-400">
                            Tidak ada thumbnail
                        </div>
                    @endif
                </div>
            </div>

            {{-- Main Form Card --}}
            <div class="lg:col-span-2 rounded-2xl border border-white/10 bg-white/5 p-5 space-y-5">

                {{-- Title --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-2">Title</label>
                    <input type="text" name="title"
                           value="{{ old('title', $article->title) }}"
                           class="w-full rounded-lg border border-white/10 bg-white/5 text-white
                                  placeholder:text-slate-500 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500/60">
                    @error('title') <small class="text-red-300">{{ $message }}</small> @enderror
                </div>

                {{-- Content --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-200 mb-2">Content</label>
                    <textarea name="content" rows="10"
                              class="w-full rounded-lg border border-white/10 bg-white/5 text-white
                                     placeholder:text-slate-500 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500/60">{{ old('content', $article->content) }}</textarea>
                    @error('content') <small class="text-red-300">{{ $message }}</small> @enderror
                </div>

                {{-- Info row --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <div class="text-xs text-slate-400">Slug (auto)</div>
                        <div class="text-slate-100 font-semibold mt-1">
                            {{ $article->slug }}
                        </div>
                    </div>

                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                        <div class="text-xs text-slate-400">Terakhir update</div>
                        <div class="text-slate-100 font-semibold mt-1">
                            {{ optional($article->updated_at)->format('d M Y, H:i') }}
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Bottom action (opsional) --}}
        <div class="flex justify-end">
            <button type="submit"
                    class="px-6 py-3 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-medium shadow">
                Update Artikel
            </button>
        </div>
    </form>

</div>
@endsection
