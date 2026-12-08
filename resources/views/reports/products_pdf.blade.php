<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Produk</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h2 { margin: 0; }
        .head { text-align: center; border-bottom: 2px solid #000; padding-bottom: 8px; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #555; padding: 5px 6px; }
        th { background: #e9ecef; }
        .r { text-align: right; } .c { text-align: center; }
        .foot { margin-top: 20px; text-align: right; }
    </style>
</head>
<body>
    <div class="head">
        <h2>{{ $company->name ?? 'Frozen Food' }}</h2>
        <div>{{ $company->address ?? '' }} | {{ $company->phone ?? '' }}</div>
        <h3 style="margin:8px 0 0">LAPORAN DATA PRODUK</h3>
    </div>
    <table>
        <thead><tr><th class="c" width="30">No</th><th>Nama Produk</th><th>Kategori</th><th>Kemasan</th><th class="r">Harga</th><th class="c">Stok</th></tr></thead>
        <tbody>
        @foreach ($products as $p)
            <tr>
                <td class="c">{{ $loop->iteration }}</td><td>{{ $p->name }}</td><td>{{ $p->category->name }}</td>
                <td>{{ $p->weight }}</td><td class="r">Rp {{ number_format($p->price, 0, ',', '.') }}</td><td class="c">{{ $p->stock }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <p>Total produk: <strong>{{ $products->count() }}</strong> &nbsp;|&nbsp; Total stok: <strong>{{ $products->sum('stock') }}</strong></p>
    <div class="foot">Dicetak pada {{ now()->format('d-m-Y H:i') }}</div>
</body>
</html>
