@extends('layouts.admin')

@section('title', 'Admin Afsan - Detail Artikel')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">
                Detail Artikel #{{ $article->id }}
            </h1>
            <p class="text-sm text-slate-300 mt-1">
                Dibuat: {{ optional($article->created_at)->format('d M Y, H:i') }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.articles.index') }}"
               class="px-5 py-2 rounded-lg bg-slate-700/60 hover:bg-slate-700 text-white font-medium">
                Kembali
            </a>
        </div>
    </div>

    {{-- Main Cards (mirip detail produk) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Thumbnail Card --}}
        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
            <div class="text-slate-300 text-sm mb-3">Thumbnail Artikel</div>

            <div class="rounded-2xl bg-white/5 border border-white/10 overflow-hidden">
                @if($article->thumbnail)
                    <img src="{{ asset('storage/'.$article->thumbnail) }}"
                         alt="{{ $article->title }}"
                         class="w-full h-[320px] object-cover">
                @else
                    <div class="w-full h-[320px] flex items-center justify-center text-slate-400">
                        Tidak ada thumbnail
                    </div>
                @endif
            </div>
        </div>

        {{-- Info Card --}}
        <div class="lg:col-span-2 rounded-2xl border border-white/10 bg-white/5 p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-slate-300 text-sm">Judul Artikel</div>
                    <div class="text-2xl font-bold text-white mt-1">
                        {{ $article->title }}
                    </div>
                </div>

                <span class="inline-flex items-center rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-xs text-emerald-200">
                    Aktif
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                    <div class="text-slate-300 text-sm">Slug</div>
                    <div class="text-white font-semibold mt-1">{{ $article->slug }}</div>
                </div>

                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                    <div class="text-slate-300 text-sm">Pembuat</div>
                    <div class="text-white font-semibold mt-1">
                        {{ optional($article->author)->name ?? 'Admin' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Content Card --}}
    <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
        <div class="text-white font-semibold mb-3">Konten</div>

        <div class="prose prose-invert max-w-none">
            {!! nl2br(e($article->content)) !!}
        </div>
    </div>

</div>
@endsection
