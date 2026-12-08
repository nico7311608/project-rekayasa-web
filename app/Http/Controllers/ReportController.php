<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function products()
    {
        $products = Product::with('category')->orderBy('name')->get();
        return view('reports.products', compact('products'));
    }

    public function productsPdf()
    {
        $products = Product::with('category')->orderBy('name')->get();
        $company = CompanyProfile::first();

        $pdf = Pdf::loadView('reports.products_pdf', compact('products', 'company'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-produk-' . now()->format('Ymd') . '.pdf');
    }
}
