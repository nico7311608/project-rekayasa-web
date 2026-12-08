@extends('layouts.admin')
@section('title', 'Produk')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk...">
        <button class="btn btn-outline-secondary">Cari</button>
    </form>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>Foto</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th width="150">Aksi</th></tr></thead>
    <tbody>
    @forelse ($products as $p)
        <tr>
            <td>{{ $products->firstItem() + $loop->index }}</td>
            <td>@if ($p->image) <img src="{{ asset('storage/' . $p->image) }}" width="60" class="rounded"> @else - @endif</td>
            <td>{{ $p->name }}<br><small class="text-muted">{{ $p->weight }}</small></td>
            <td>{{ $p->category->name }}</td>
            <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
            <td>{{ $p->stock }}</td>
            <td><span class="badge bg-{{ $p->is_available ? 'success' : 'secondary' }}">{{ $p->is_available ? 'Tersedia' : 'Kosong' }}</span></td>
            <td>
                <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-warning">Ubah</a>
                <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                    @csrf @method('DELETE') <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
