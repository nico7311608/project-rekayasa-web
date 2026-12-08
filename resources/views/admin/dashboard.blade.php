@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['Produk', $totalProducts, 'bi-box-seam', 'primary', 'admin.products.index'],
            ['Kategori', $totalCategories, 'bi-tags', 'success', 'admin.categories.index'],
            ['Artikel', $totalArticles, 'bi-newspaper', 'warning', 'admin.articles.index'],
            ['Galeri', $totalGalleries, 'bi-images', 'info', 'admin.galleries.index'],
        ];
    @endphp
    @foreach ($cards as [$label, $total, $icon, $color, $route])
    <div class="col-md-3">
        <a href="{{ route($route) }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div><div class="text-muted">{{ $label }}</div><h2 class="mb-0 text-dark">{{ $total }}</h2></div>
                    <i class="bi {{ $icon }} fs-1 text-{{ $color }}"></i>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

@if ($lowStock > 0)
<div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> Ada <strong>{{ $lowStock }}</strong> produk dengan stok menipis (&le; 10).</div>
@endif

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Produk Terbaru</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr></thead>
            <tbody>
            @forelse ($latestProducts as $p)
                <tr><td>{{ $p->name }}</td><td>{{ $p->category->name }}</td><td>Rp {{ number_format($p->price, 0, ',', '.') }}</td><td>{{ $p->stock }}</td></tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
