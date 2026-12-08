<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
            'totalArticles' => Article::count(),
            'totalGalleries' => Gallery::count(),
            'lowStock' => Product::where('stock', '<=', 10)->count(),
            'latestProducts' => Product::with('category')->latest()->take(5)->get(),
        ]);
    }
}
