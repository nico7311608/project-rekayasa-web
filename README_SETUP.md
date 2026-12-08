# Backend Company Profile Frozen Food (Laravel 11/12)

Folder ini berisi file **tambahan/pengganti** untuk project Laravel baru. Salin ke dalam project Laravel.

## 1. Persiapan (butuh PHP 8.2+, Composer, MySQL/XAMPP)
```bash
composer create-project laravel/laravel frozenfood
cd frozenfood
composer require barryvdh/laravel-dompdf
```

## 2. Salin file
Salin isi folder ini (`app`, `bootstrap`, `database`, `resources`, `routes`) ke root project `frozenfood`,
pilih **Replace** jika ada file yang sama (bootstrap/app.php, routes/web.php, AppServiceProvider.php, DatabaseSeeder.php, Controller.php).

## 3. Konfigurasi .env (MySQL)
```
APP_NAME="Frozen Food"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=frozenfood
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database
```
Buat database kosong `frozenfood` di phpMyAdmin.

## 4. Jalankan
```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```
Buka http://127.0.0.1:8000 (website) dan http://127.0.0.1:8000/login (admin).

**Akun admin:** `admin@frozenfood.test` / `admin123`

## 5. Export database (.sql) untuk dikumpulkan
Setelah menambah data contoh dan foto:
```bash
mysqldump -u root frozenfood > database/frozenfood.sql
```
(atau phpMyAdmin > pilih database > Export).

## 6. GitHub
```bash
git init
git add .
git commit -m "Backend company profile frozen food"
git branch -M main
git remote add origin https://github.com/USERNAME/REPO.git
git push -u origin main
```
Repository harus **Public** untuk bonus Wasmer. File `.env` tidak ikut ter-push (sudah di .gitignore).

## 7. Cek fitur sebelum rekam video
Login > Dashboard > Tambah/Ubah/Hapus data > Upload gambar (Produk/Artikel/Galeri) > Laporan Produk > Cetak PDF > Logout.

## Pemenuhan syarat tugas
| Syarat | Implementasi |
|---|---|
| Auth manual | `AuthController`, session `admin_id`, `Hash::make`/`Hash::check`, tanpa package auth |
| Middleware | `AdminAuth` (alias `auth.admin`) membungkus semua route `/admin` |
| CRUD | Kategori, Produk, Artikel, Galeri, Profil Perusahaan |
| Report PDF | `ReportController@productsPdf` (DomPDF) |
| Dashboard | `DashboardController` + `admin/dashboard.blade.php` |
| Validasi | `$request->validate()` di semua controller/form |
| Upload | Produk (foto), Artikel (thumbnail), Galeri (foto), Profil (logo) |
