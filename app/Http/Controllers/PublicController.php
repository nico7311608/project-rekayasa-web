<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Product;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'profile' => CompanyProfile::first(),
            'products' => Product::with('category')->where('is_available', true)->latest()->get(),
            'articles' => Article::where('status', 'published')->latest('published_at')->take(6)->get(),
            'galleries' => Gallery::latest()->take(8)->get(),
        ]);
    }
}
