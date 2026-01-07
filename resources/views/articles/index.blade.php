@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

@php
    $activeSort = request('sort', 'all');
@endphp

<div class="max-w-7xl mx-auto py-10 px-4 space-y-10">

    {{-- Header --}}
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Artikel & Edukasi</h1>
        <p class="text-slate-600 mt-1">Baca tips kesehatan, nutrisi, dan aktivitas.</p>
    </div>

    {{-- Navigation / Filter --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="inline-flex rounded-xl bg-white border shadow-sm p-1">
            <a href="{{ route('articles.index', ['q' => request('q')]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium {{ $activeSort === 'all' ? 'bg-emerald-600 text-white' : 'text-slate-700 hover:bg-slate-50' }}">
                Semua
            </a>

            <a href="{{ route('articles.index', ['sort' => 'latest', 'q' => request('q')]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium {{ $activeSort === 'latest' ? 'bg-emerald-600 text-white' : 'text-slate-700 hover:bg-slate-50' }}">
                Terbaru
            </a>

            <a href="{{ route('articles.index', ['sort' => 'popular', 'q' => request('q')]) }}"
               class="px-4 py-2 rounded-lg text-sm font-medium {{ $activeSort === 'popular' ? 'bg-emerald-600 text-white' : 'text-slate-700 hover:bg-slate-50' }}">
                Populer
            </a>
        </div>

        {{-- Search --}}
        <form method="GET" action="{{ route('articles.index') }}" class="w-full sm:w-auto">
            <input type="hidden" name="sort" value="{{ request('sort','all') }}">
            <div class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari artikel..."
                       class="w-full sm:w-72 rounded-xl border px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                <button class="px-4 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-800">
                    Cari
                </button>
            </div>
        </form>
    </div>

    {{-- Featured Swiper (tanpa tombol panah < >) --}}
    @if($banners->count())
        <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
            <div class="swiper myFeaturedSwiper">
                <div class="swiper-wrapper">
                    @foreach($banners as $banner)
                        <div class="swiper-slide">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 p-6 lg:p-8">
                                {{-- Text --}}
                                <div class="lg:col-span-2">
                                    <div class="text-xs font-semibold tracking-wide text-emerald-700 uppercase">
                                        Featured
                                    </div>

                                    <h2 class="text-2xl lg:text-3xl font-bold text-slate-900 mt-2">
                                        {{ $banner->title }}
                                    </h2>

                                    <p class="text-slate-600 mt-3">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($banner->content), 120) }}
                                    </p>

                                    <a href="{{ route('articles.show', $banner->slug) }}"
                                       class="inline-flex items-center mt-5 px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-medium hover:bg-emerald-500">
                                        Baca sekarang
                                    </a>
                                </div>

                                {{-- Image --}}
                                <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
                                    @if($banner->thumbnail)
                                        <img src="{{ asset('storage/'.$banner->thumbnail) }}"
                                             alt="{{ $banner->title }}"
                                             class="w-full h-[220px] lg:h-full object-cover">
                                    @else
                                        <div class="w-full h-[220px] lg:h-full bg-slate-100 flex items-center justify-center text-slate-400">
                                            Tidak ada gambar
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Dots --}}
                <div class="swiper-pagination px-6 pb-6"></div>
            </div>
        </div>
    @endif

    {{-- List --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($articles as $article)
            <a href="{{ route('articles.show', $article->slug) }}"
               class="group rounded-2xl border bg-white shadow-sm overflow-hidden hover:shadow-md transition">
                {{-- Thumbnail --}}
                @if($article->thumbnail)
                    <img src="{{ asset('storage/'.$article->thumbnail) }}"
                         alt="{{ $article->title }}"
                         class="w-full h-44 object-cover">
                @else
                    <div class="w-full h-44 bg-slate-100"></div>
                @endif

                <div class="p-5">
                    <div class="text-xs text-slate-500">
                        {{ optional($article->created_at)->format('d M Y') }}
                    </div>

                    <div class="mt-2 font-semibold text-slate-900 group-hover:text-emerald-700 line-clamp-2">
                        {{ $article->title }}
                    </div>

                    <div class="mt-2 text-sm text-slate-600 line-clamp-3">
                        {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 110) }}
                    </div>

                    <div class="mt-4 text-sm font-medium text-emerald-700">
                        Baca selengkapnya →
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-slate-500">
                Belum ada artikel.
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($articles->hasPages())
        <div class="pt-4">
            {{ $articles->links() }}
        </div>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Swiper('.myFeaturedSwiper', {
        loop: true,
        spaceBetween: 16,
        speed: 600,
        grabCursor: true,
        autoplay: { delay: 3500, disableOnInteraction: false },
        pagination: { el: '.swiper-pagination', clickable: true },
    });
});
</script>
@endsection
