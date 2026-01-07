@extends('layouts.admin')

@section('title','Edit Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Edit Produk</h3>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="table-card">
    <form method="POST"
          action="{{ route('admin.products.update', $product->id) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $product->name) }}"
                   required>
        </div>

        {{-- Harga & Stok --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Harga</label>
                <input type="number"
                       name="price"
                       class="form-control"
                       value="{{ old('price', $product->price) }}"
                       min="0"
                       required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Stok</label>
                <input type="number"
                       name="stock"
                       class="form-control"
                       value="{{ old('stock', $product->stock) }}"
                       min="0"
                       required>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description"
                      rows="4"
                      class="form-control"
                      required>{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- Gambar --}}
        <div class="mb-4">
            <label class="form-label">Gambar Produk</label>

            @if($product->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/'.$product->image) }}"
                         class="img-thumbnail"
                         style="max-height:150px"
                         alt="Product Image">
                </div>
            @endif

            <input type="file"
                   name="image"
                   class="form-control">

            <small class="text-muted">
                Upload gambar baru untuk mengganti gambar lama (jpg, png, webp, jfif | max 2MB)
            </small>
        </div>

        {{-- Submit --}}
        <button class="btn btn-primary">
            <i class="bi bi-save"></i> Update Produk
        </button>
    </form>
</div>

@endsection
