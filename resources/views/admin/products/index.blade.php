@extends('layouts.admin')

@section('title','Admin Afsan - Kelola Produk')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-100">Manajemen Produk</h1>
            <p class="text-sm text-slate-400 mt-1">Kelola data produk, stok, harga, dan gambar.</p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">
            <i class="bi bi-plus-circle me-1"></i> Tambah Produk
        </a>
    </div>

    <div class="bg-slate-800/60 rounded-2xl overflow-hidden border border-slate-700/60">
        <table class="w-full text-sm">
            <thead class="bg-slate-800 text-slate-300 border-b border-slate-700/60">
                <tr>
                    <th class="text-left px-5 py-4 w-20">Gambar</th>
                    <th class="text-left px-5 py-4">Nama</th>
                    <th class="text-center px-5 py-4 w-40">Harga</th>
                    <th class="text-center px-5 py-4 w-28">Stok</th>
                    <th class="text-center px-5 py-4 w-56">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-700/60 text-slate-200">
                @forelse($products as $product)
                    @php
                        $inStock = (int) $product->stock > 0;
                    @endphp

                    <tr class="hover:bg-slate-800/40 transition">
                        {{-- GAMBAR --}}
                        <td class="px-5 py-4">
                            @if($product->image)
                                <div class="w-14 h-14 rounded-xl overflow-hidden bg-slate-700/40 flex items-center justify-center">
                                    <img
                                        src="{{ asset('storage/'.$product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-cover"
                                        loading="lazy"
                                    >
                                </div>
                            @else
                                <div class="w-14 h-14 rounded-xl bg-slate-700/40 flex items-center justify-center text-slate-300 text-xs">
                                    N/A
                                </div>
                            @endif
                        </td>

                        {{-- NAMA --}}
                        <td class="px-5 py-4">
                            <div class="font-semibold text-slate-100 leading-tight">
                                {{ $product->name }}
                            </div>
                            <div class="text-xs text-slate-400 mt-1 line-clamp-1">
                                {{ \Illuminate\Support\Str::limit($product->description ?? '', 70) }}
                            </div>
                        </td>

                        {{-- HARGA --}}
                        <td class="px-5 py-4 text-center font-semibold text-slate-100">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        {{-- STOK --}}
                        <td class="px-5 py-4 text-center">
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
                        </td>

                        {{-- AKSI --}}
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.products.show', $product) }}"
                                   class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg
                                          bg-slate-700/60 hover:bg-slate-700 text-slate-100">
                                    Detail
                                </a>

                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg
                                          bg-blue-600 hover:bg-blue-700 text-white">
                                    Edit
                                </a>

                                <form action="{{ route('admin.products.destroy', $product) }}"
                                      method="POST"
                                      class="js-confirm-form"
                                      data-title="Hapus produk ini?"
                                      data-text="Produk akan dihapus permanen dan tidak bisa dikembalikan."
                                      data-icon="warning"
                                      data-confirm-text="Ya, hapus">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 px-3 py-2 rounded-lg
                                                   bg-red-600 hover:bg-red-700 text-white">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                            Belum ada produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $products->links() }}
    </div>

</div>
@endsection
