@extends('layouts.admin')
@section('title', 'Galeri')
@section('content')
<a href="{{ route('admin.galleries.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-lg"></i> Tambah Foto</a>
<div class="row g-3">
    @forelse ($galleries as $g)
    <div class="col-md-3">
        <div class="card shadow-sm h-100">
            <img src="{{ asset('storage/' . $g->image) }}" class="card-img-top" style="height:160px;object-fit:cover">
            <div class="card-body">
                <h6 class="mb-1">{{ $g->title }}</h6>
                <small class="text-muted">{{ $g->caption }}</small>
            </div>
            <div class="card-footer bg-white">
                <a href="{{ route('admin.galleries.edit', $g) }}" class="btn btn-sm btn-warning">Ubah</a>
                <form action="{{ route('admin.galleries.destroy', $g) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">
                    @csrf @method('DELETE') <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted">Belum ada foto.</div>
    @endforelse
</div>
<div class="mt-3">{{ $galleries->links() }}</div>
@endsection
