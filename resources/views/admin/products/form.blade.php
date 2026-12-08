@extends('layouts.admin')
@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('content')
<div class="card shadow-sm"><div class="card-body">
<form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf @if ($product->exists) @method('PUT') @endif
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror">
            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control @error('stock') is-invalid @enderror">
            @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Berat / Kemasan</label>
            <input type="text" name="weight" value="{{ old('weight', $product->weight) }}" class="form-control" placeholder="500 gr">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Foto Produk (jpg/png, maks 2 MB)</label>
        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/png,image/jpeg">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($product->image) <img src="{{ asset('storage/' . $product->image) }}" width="120" class="mt-2 rounded"> @endif
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="is_available" value="1" id="avail" class="form-check-input" @checked(old('is_available', $product->exists ? $product->is_available : true))>
        <label for="avail" class="form-check-label">Produk tersedia</label>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Batal</a>
</form></div></div>
@endsection
