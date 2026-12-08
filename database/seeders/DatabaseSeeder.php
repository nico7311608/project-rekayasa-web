<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (password disimpan dalam bentuk hash)
        User::updateOrCreate(
            ['email' => 'admin@frozenfood.test'],
            ['name' => 'Administrator', 'password' => Hash::make('admin123')]
        );

        CompanyProfile::firstOrCreate(['id' => 1], [
            'name' => 'Frozen Food Nusantara',
            'description' => 'Usaha frozen food yang menyediakan nugget, sosis, bakso, dimsum, dan seafood beku berkualitas, higienis, dan praktis untuk keluarga.',
            'vision' => 'Menjadi penyedia frozen food terpercaya di Indonesia.',
            'mission' => "Menjaga kualitas dan kebersihan produk.\nMenjaga rantai dingin hingga ke tangan pelanggan.\nMemberikan harga yang terjangkau.",
            'address' => 'Jl. Contoh No. 1, Jakarta',
            'phone' => '081234567890',
            'email' => 'info@frozenfood.test',
            'operational_hours' => 'Senin - Sabtu, 08.00 - 20.00 WIB',
        ]);

        $cats = collect(['Nugget', 'Sosis', 'Bakso', 'Dimsum', 'Seafood'])
            ->mapWithKeys(fn ($n) => [$n => Category::firstOrCreate(['name' => $n])]);

        $products = [
            ['Nugget', 'Nugget Ayam Crispy', 35000, 50, '500 gr'],
            ['Sosis', 'Sosis Sapi Premium', 28000, 40, '400 gr'],
            ['Bakso', 'Bakso Sapi Jumbo', 32000, 30, '500 gr'],
            ['Dimsum', 'Dimsum Ayam Udang', 30000, 25, '10 pcs'],
            ['Seafood', 'Udang Kupas Beku', 65000, 20, '500 gr'],
        ];
        foreach ($products as [$cat, $name, $price, $stock, $weight]) {
            Product::firstOrCreate(['name' => $name], [
                'category_id' => $cats[$cat]->id, 'price' => $price, 'stock' => $stock,
                'weight' => $weight, 'description' => "$name, praktis disajikan.", 'is_available' => true,
            ]);
        }

        Article::firstOrCreate(['title' => 'Tips Menyimpan Frozen Food agar Awet'], [
            'author' => 'Admin', 'published_at' => now()->toDateString(), 'status' => 'published',
            'content' => 'Simpan frozen food pada suhu -18°C dan hindari pembekuan ulang setelah produk mencair.',
        ]);
    }
}
