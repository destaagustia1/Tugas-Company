<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\CompanyProfileController;

Route::get('/', fn()=> view('home'))->name('home');
Route::get('/about', function(){
    $profile = \App\Models\CompanyProfile::first();
    return view('about', compact('profile'));
})->name('about');
Route::get('/contact', fn()=> view('contact'))->name('contact');

// Products - Public
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Artikel & Galeri - Public
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/galleries', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/galleries/{gallery}', [GalleryController::class, 'show'])->name('galleries.show');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin - Harus Login
Route::middleware('auth')->group(function () {

    // === TAMBAHAN 1: Dashboard bawa data ===
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard', [
            'totalProducts' => \App\Models\Product::count(),
            'totalArticles' => \App\Models\Article::count(),
            'totalGalleries' => \App\Models\Gallery::count(),
            'latestProducts' => \App\Models\Product::latest()->take(5)->get(),
        ]);
    })->name('admin.dashboard');

    // === TAMBAHAN 2: PDF Laporan Product ===
    Route::get('/admin/products/pdf', [ProductController::class, 'pdf'])->name('admin.products.pdf');

    // CRUD Admin - Tambah/Edit/Hapus
    Route::resource('admin/products', ProductController::class)->except(['index','show'])->names([
        'create' => 'products.create',
        'store' => 'products.store',
        'edit' => 'products.edit',
        'update' => 'products.update',
        'destroy' => 'products.destroy',
    ]);
    Route::resource('admin/articles', ArticleController::class)->except(['index','show'])->names([
        'create' => 'articles.create',
        'store' => 'articles.store',
        'edit' => 'articles.edit',
        'update' => 'articles.update',
        'destroy' => 'articles.destroy',
    ]);
    Route::resource('admin/galleries', GalleryController::class)->except(['index','show'])->names([
        'create' => 'galleries.create',
        'store' => 'galleries.store',
        'edit' => 'galleries.edit',
        'update' => 'galleries.update',
        'destroy' => 'galleries.destroy',
    ]);

    // CRUD Profil Perusahaan - Admin only
    Route::get('/admin/company-profiles/{company_profile}/edit', [CompanyProfileController::class, 'edit'])->name('admin.company-profiles.edit');
    Route::put('/admin/company-profiles/{company_profile}', [CompanyProfileController::class, 'update'])->name('admin.company-profiles.update');
});