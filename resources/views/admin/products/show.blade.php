@extends('layouts.admin')

@section('title', 'Admin Afsan - Detail Produk')

@section('content')
<div class="max-w-6xl space-y-6">

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-slate-100">Detail Produk #{{ $product->id }}</h1>
            <p class="text-sm text-slate-400">
                Dibuat: {{ $product->created_at?->format('d M Y, H:i') }}
            </p>
        </div>

        <div></div>
            <a href="{{ route('admin.products.index') }}"
               class="px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white">
                Kembali
            </a>
        </div>
    </div>

    {{-- Content --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: Image --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-slate-800 rounded-xl p-6">
                <p class="text-sm text-slate-400 mb-3">Gambar Produk</p>

                @if($product->image)
                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-slate-900/40 border border-slate-700/60">
                        <img src="{{ asset('storage/'.$product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-full aspect-square rounded-xl bg-slate-900/30 border border-slate-700/60 flex items-center justify-center text-slate-400">
                        Tidak ada gambar
                    </div>
                @endif
            </div>
        </div>

        {{-- RIGHT: Details --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-slate-800 rounded-xl p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm text-slate-400">Nama Produk</p>
                        <p class="text-slate-100 font-semibold text-lg">{{ $product->name }}</p>
                    </div>

                    @php $inStock = (int)($product->stock ?? 0) > 0; @endphp
                    @if($inStock)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                     bg-emerald-900/40 text-emerald-200 border border-emerald-800/60">
                            {{ $product->stock }} tersedia
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold
                                     bg-red-900/40 text-red-200 border border-red-800/60">
                            Habis
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5 text-sm">
                    <div class="bg-slate-900/30 border border-slate-700/50 rounded-lg p-4">
                        <p class="text-slate-400">Harga</p>
                        <p class="text-slate-100 font-semibold">
                            Rp {{ number_format((int)($product->price ?? 0), 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="bg-slate-900/30 border border-slate-700/50 rounded-lg p-4">
                        <p class="text-slate-400">Stok</p>
                        <p class="text-slate-100 font-semibold">
                            {{ (int)($product->stock ?? 0) }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-800 rounded-xl p-6">
                <h2 class="text-sm font-semibold text-slate-200 mb-3">Deskripsi</h2>
                <p class="text-sm text-slate-200 whitespace-pre-line">
                    {{ $product->description ?? '-' }}
                </p>
            </div>
        </div>

    </div>
</div>
@endsection
