@php
    $wa = preg_replace('/\D/', '', $profile->phone ?? '');
    if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
    $categories = $products->pluck('category.name')->unique()->values();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->name ?? 'Frozen Food' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --brand: #0d6efd; --dark: #0b2a4a; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', system-ui, sans-serif; color: #263445; }
        .hero { background: linear-gradient(135deg, #0b2a4a 0%, #0d6efd 100%); color: #fff; padding: 110px 0 90px; }
        .hero .logo { height: 90px; background: #fff; border-radius: 16px; padding: 8px; }
        .section-title { font-weight: 700; color: var(--dark); }
        .section-title::after { content: ''; display: block; width: 60px; height: 4px; background: var(--brand); border-radius: 2px; margin-top: 8px; }
        .card-hover { transition: transform .2s, box-shadow .2s; border: 0; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,.12) !important; }
        .img-fixed { height: 190px; object-fit: cover; }
        .img-ph { height: 190px; background: #e8f1fd; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #9ec5fe; }
        .gallery img { height: 190px; width: 100%; object-fit: cover; border-radius: 12px; transition: transform .2s; }
        .gallery img:hover { transform: scale(1.03); cursor: zoom-in; }
        .filter-btn.active { background: var(--brand); color: #fff; }
        footer { background: var(--dark); color: #cfe0f5; }
        .wa-float { position: fixed; right: 20px; bottom: 20px; background: #25d366; color: #fff; width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; box-shadow: 0 4px 12px rgba(0,0,0,.3); z-index: 99; }
    </style>
     <style>
        @media print {
            body * { display: none !important; }
            body::before { content: "Halaman ini tidak dapat dicetak."; display: block; font-size: 20px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: var(--dark)">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#home"><i class="bi bi-snow2"></i> {{ $profile->name ?? 'Frozen Food' }}</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="#artikel">Artikel</a></li>
                <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
                <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="{{ route('login') }}"><i class="bi bi-person-lock"></i> Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<header id="home" class="hero text-center">
    <div class="container">
        @if (!empty($profile?->logo)) <img src="{{ asset('storage/' . $profile->logo) }}" class="logo mb-4" alt="Logo"> @endif
        <h1 class="display-4 fw-bold">{{ $profile->name ?? 'Frozen Food' }}</h1>
        <p class="lead mx-auto mt-3" style="max-width:700px">{{ $profile->description ?? '' }}</p>
        <div class="mt-4">
            <a href="#produk" class="btn btn-light btn-lg me-2">Lihat Produk</a>
            @if ($wa) <a href="https://wa.me/{{ $wa }}" target="_blank" class="btn btn-success btn-lg"><i class="bi bi-whatsapp"></i> Pesan Sekarang</a> @endif
        </div>
    </div>
</header>

<section id="tentang" class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Tentang Kami</h2>
        <div class="row g-4">
            <div class="col-md-6"><div class="card card-hover shadow-sm h-100"><div class="card-body p-4">
                <h5><i class="bi bi-eye text-primary"></i> Visi</h5>
                <p class="mb-0">{{ $profile->vision ?? '-' }}</p>
            </div></div></div>
            <div class="col-md-6"><div class="card card-hover shadow-sm h-100"><div class="card-body p-4">
                <h5><i class="bi bi-bullseye text-primary"></i> Misi</h5>
                <p class="mb-0" style="white-space:pre-line">{{ $profile->mission ?? '-' }}</p>
            </div></div></div>
        </div>
    </div>
</section>

<section id="produk" class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title mb-4">Produk Kami</h2>
        <div class="mb-4 d-flex flex-wrap gap-2">
            <button class="btn btn-outline-primary btn-sm filter-btn active" data-filter="all">Semua</button>
            @foreach ($categories as $c)
                <button class="btn btn-outline-primary btn-sm filter-btn" data-filter="{{ \Illuminate\Support\Str::slug($c) }}">{{ $c }}</button>
            @endforeach
        </div>
        <div class="row g-4">
        @forelse ($products as $p)
            <div class="col-6 col-md-4 col-lg-3 product-item" data-cat="{{ \Illuminate\Support\Str::slug($p->category->name) }}">
                <div class="card card-hover shadow-sm h-100">
                    @if ($p->image) <img src="{{ asset('storage/' . $p->image) }}" class="card-img-top img-fixed" alt="{{ $p->name }}">
                    @else <div class="img-ph"><i class="bi bi-box-seam"></i></div> @endif
                    <div class="card-body">
                        <span class="badge bg-primary-subtle text-primary-emphasis">{{ $p->category->name }}</span>
                        <h6 class="mt-2 mb-1">{{ $p->name }}</h6>
                        <small class="text-muted">{{ $p->weight }}</small>
                        <div class="fw-bold text-primary fs-5 mt-1">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                        @if ($p->stock <= 0) <small class="text-danger">Stok habis</small> @endif
                    </div>
                    @if ($wa)
                    <div class="card-footer bg-white border-0 pb-3">
                        <a class="btn btn-success btn-sm w-100" target="_blank"
                           href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Halo, saya ingin memesan ' . $p->name) }}"><i class="bi bi-whatsapp"></i> Pesan</a>
                    </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada produk.</p>
        @endforelse
        </div>
    </div>
</section>

<section id="artikel" class="py-5">
    <div class="container">
        <h2 class="section-title mb-4">Artikel &amp; Berita</h2>
        <div class="row g-4">
        @forelse ($articles as $a)
            <div class="col-md-4"><div class="card card-hover shadow-sm h-100">
                @if ($a->thumbnail) <img src="{{ asset('storage/' . $a->thumbnail) }}" class="card-img-top img-fixed" alt="{{ $a->title }}">
                @else <div class="img-ph"><i class="bi bi-newspaper"></i></div> @endif
                <div class="card-body">
                    <small class="text-muted"><i class="bi bi-calendar3"></i> {{ $a->published_at->format('d M Y') }} &middot; {{ $a->author }}</small>
                    <h5 class="mt-2">{{ $a->title }}</h5>
                    <p class="mb-0 text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($a->content), 130) }}</p>
                </div>
            </div></div>
        @empty
            <p class="text-muted">Belum ada artikel.</p>
        @endforelse
        </div>
    </div>
</section>

<section id="galeri" class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title mb-4">Galeri</h2>
        <div class="row g-3 gallery">
        @forelse ($galleries as $g)
            <div class="col-6 col-md-3">
                <img src="{{ asset('storage/' . $g->image) }}" alt="{{ $g->title }}" title="{{ $g->title }}"
                     data-bs-toggle="modal" data-bs-target="#imgModal" data-src="{{ asset('storage/' . $g->image) }}" data-title="{{ $g->title }}">
            </div>
        @empty
            <p class="text-muted">Belum ada foto.</p>
        @endforelse
        </div>
    </div>
</section>

<footer id="kontak" class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <h4 class="text-white">{{ $profile->name ?? 'Frozen Food' }}</h4>
                <p>{{ $profile->description ?? '' }}</p>
            </div>
            <div class="col-md-6">
                <h5 class="text-white">Kontak</h5>
                <p class="mb-1"><i class="bi bi-geo-alt"></i> {{ $profile->address ?? '' }}</p>
                <p class="mb-1"><i class="bi bi-telephone"></i> {{ $profile->phone ?? '' }}</p>
                <p class="mb-1"><i class="bi bi-envelope"></i> {{ $profile->email ?? '' }}</p>
                <p class="mb-0"><i class="bi bi-clock"></i> {{ $profile->operational_hours ?? '-' }}</p>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center mb-0 small">&copy; {{ date('Y') }} {{ $profile->name ?? 'Frozen Food' }}. All rights reserved.</p>
    </div>
</footer>

@if ($wa) <a href="https://wa.me/{{ $wa }}" target="_blank" class="wa-float" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a> @endif

<div class="modal fade" id="imgModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h6 class="modal-title" id="imgTitle"></h6><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body p-0"><img id="imgFull" class="img-fluid w-100" alt=""></div>
</div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.filter-btn').forEach(btn => btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const f = btn.dataset.filter;
        document.querySelectorAll('.product-item').forEach(el => {
            el.style.display = (f === 'all' || el.dataset.cat === f) ? '' : 'none';
        });
    }));
    document.getElementById('imgModal').addEventListener('show.bs.modal', e => {
        document.getElementById('imgFull').src = e.relatedTarget.dataset.src;
        document.getElementById('imgTitle').textContent = e.relatedTarget.dataset.title;
    });
</script>
</body>
</html>