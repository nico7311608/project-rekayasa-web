@extends('layouts.admin')
@section('title', $gallery->exists ? 'Ubah Galeri' : 'Tambah Foto Galeri')
@section('content')
<div class="card shadow-sm"><div class="card-body">
<form method="POST" enctype="multipart/form-data" action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}">
    @csrf @if ($gallery->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="title" value="{{ old('title', $gallery->title) }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Keterangan</label>
        <textarea name="caption" rows="2" class="form-control">{{ old('caption', $gallery->caption) }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Foto (jpg/png, maks 2 MB)</label>
        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/png,image/jpeg">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($gallery->image) <img src="{{ asset('storage/' . $gallery->image) }}" width="160" class="mt-2 rounded"> @endif
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">Batal</a>
</form></div></div>
@endsection
