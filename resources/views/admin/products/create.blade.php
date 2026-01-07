@extends('layouts.admin')

@section('title','Admin Afsan - Tambah Produk')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-100">Tambah Produk</h1>
            <p class="text-sm text-slate-400 mt-1">Tambah produk baru beserta stok, harga, dan gambar.</p>
        </div>

        <a href="{{ route('admin.products.index') }}"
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
            <div class="text-sm font-semibold text-slate-200">Form Tambah Produk</div>
            <div class="text-xs text-slate-400 mt-1">Lengkapi data produk lalu simpan.</div>
        </div>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            {{-- Nama --}}
            <div>
                <label class="text-sm text-slate-300">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full mt-2 bg-slate-900/40 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-600/40"
                       placeholder="Contoh: Vitamin C" required>
            </div>

            {{-- Harga + Stok --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-slate-300">Harga</label>
                    <input type="number" name="price" value="{{ old('price') }}" min="0"
                           class="w-full mt-2 bg-slate-900/40 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-600/40"
                           placeholder="35000" required>
                    <p class="text-xs text-slate-500 mt-1">Masukkan angka tanpa titik/koma.</p>
                </div>

                <div>
                    <label class="text-sm text-slate-300">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock') }}" min="0"
                           class="w-full mt-2 bg-slate-900/40 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-600/40"
                           placeholder="30" required>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="text-sm text-slate-300">Deskripsi</label>
                <textarea name="description" rows="5"
                          class="w-full mt-2 bg-slate-900/40 border border-slate-700 rounded-xl px-4 py-3 text-slate-100 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-600/40"
                          placeholder="Tulis deskripsi produk..." required>{{ old('description') }}</textarea>
            </div>

            {{-- Gambar --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">
                <div class="lg:col-span-2">
                    <label class="text-sm text-slate-300">Gambar (opsional)</label>

                    <div class="mt-2 bg-slate-900/30 border border-slate-700/60 rounded-xl p-4">
                        <input
                            type="file"
                            name="image"
                            id="imageInput"
                            accept=".jpg,.jpeg,.png,.webp,.jfif"
                            class="block w-full text-sm text-slate-200
                                   file:mr-4 file:py-2 file:px-4
                                   file:rounded-lg file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-slate-700/60 file:text-slate-100
                                   hover:file:bg-slate-700"
                        >
                        <p class="text-xs text-slate-500 mt-2">Format: jpg/jpeg/png/webp/jfif, max 2MB.</p>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <p class="text-sm text-slate-300 mb-2">Preview</p>
                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-slate-900/30 border border-slate-700/60 flex items-center justify-center">
                        <img id="imgPreview" src="" alt="preview" class="hidden w-full h-full object-cover">
                        <span id="previewText" class="text-xs text-slate-500">Belum ada gambar</span>
                    </div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('imageInput');
  const img = document.getElementById('imgPreview');
  const text = document.getElementById('previewText');

  if (!input) return;

  input.addEventListener('change', () => {
    const file = input.files && input.files[0];
    if (!file) {
      img.src = '';
      img.classList.add('hidden');
      text.classList.remove('hidden');
      return;
    }

    const url = URL.createObjectURL(file);
    img.src = url;
    img.classList.remove('hidden');
    text.classList.add('hidden');
  });
});
</script>
@endpush
