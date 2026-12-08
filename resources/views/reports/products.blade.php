@extends('layouts.admin')
@section('title', 'Laporan Data Produk')
@section('content')
<a href="{{ route('admin.reports.products.pdf') }}" target="_blank" class="btn btn-danger mb-3"><i class="bi bi-file-earmark-pdf"></i> Cetak / Export PDF</a>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-striped mb-0">
    <thead><tr><th>No</th><th>Nama Produk</th><th>Kategori</th><th>Kemasan</th><th>Harga</th><th>Stok</th></tr></thead>
    <tbody>
    @forelse ($products as $p)
        <tr><td>{{ $loop->iteration }}</td><td>{{ $p->name }}</td><td>{{ $p->category->name }}</td><td>{{ $p->weight }}</td><td>Rp {{ number_format($p->price, 0, ',', '.') }}</td><td>{{ $p->stock }}</td></tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
@endsection
