@extends('layouts.admin')
@section('title', $article->exists ? 'Ubah Artikel' : 'Tambah Artikel')
@section('content')
<div class="card shadow-sm"><div class="card-body">
<form method="POST" enctype="multipart/form-data" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
    @csrf @if ($article->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="title" value="{{ old('title', $article->title) }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Penulis</label>
            <input type="text" name="author" value="{{ old('author', $article->author) }}" class="form-control @error('author') is-invalid @enderror">
            @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="published_at" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d')) }}" class="form-control @error('published_at') is-invalid @enderror">
            @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="published" @selected(old('status', $article->status) === 'published')>Published</option>
                <option value="draft" @selected(old('status', $article->status) === 'draft')>Draft</option>
            </select>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Isi Artikel</label>
        <textarea name="content" rows="8" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content) }}</textarea>
        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Thumbnail (jpg/png, maks 2 MB)</label>
        <input type="file" name="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror" accept="image/png,image/jpeg">
        @error('thumbnail') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($article->thumbnail) <img src="{{ asset('storage/' . $article->thumbnail) }}" width="140" class="mt-2 rounded"> @endif
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>
</form></div></div>
@endsection
