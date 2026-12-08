@extends('layouts.admin')
@section('title', 'Artikel / Berita')
@section('content')
<a href="{{ route('admin.articles.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah Artikel</a>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>Thumbnail</th><th>Judul</th><th>Penulis</th><th>Tanggal</th><th>Status</th><th width="150">Aksi</th></tr></thead>
    <tbody>
    @forelse ($articles as $a)
        <tr>
            <td>{{ $articles->firstItem() + $loop->index }}</td>
            <td>@if ($a->thumbnail) <img src="{{ asset('storage/' . $a->thumbnail) }}" width="70" class="rounded"> @else - @endif</td>
            <td>{{ $a->title }}</td>
            <td>{{ $a->author }}</td>
            <td>{{ $a->published_at->format('d M Y') }}</td>
            <td><span class="badge bg-{{ $a->status === 'published' ? 'success' : 'secondary' }}">{{ ucfirst($a->status) }}</span></td>
            <td>
                <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-sm btn-warning">Ubah</a>
                <form action="{{ route('admin.articles.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                    @csrf @method('DELETE') <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $articles->links() }}</div>
@endsection
