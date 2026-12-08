@extends('layouts.admin')
@section('title', 'Kategori Produk')
@section('content')
<a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover mb-0">
    <thead><tr><th>#</th><th>Nama</th><th>Deskripsi</th><th>Jumlah Produk</th><th width="150">Aksi</th></tr></thead>
    <tbody>
    @forelse ($categories as $c)
        <tr>
            <td>{{ $categories->firstItem() + $loop->index }}</td>
            <td>{{ $c->name }}</td>
            <td>{{ $c->description }}</td>
            <td>{{ $c->products_count }}</td>
            <td>
                <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-warning">Ubah</a>
                <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE') <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $categories->links() }}</div>
@endsection
