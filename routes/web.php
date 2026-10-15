<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', fn()=> view('home'))->name('home');
Route::get('/about', fn()=> view('about'))->name('about');
Route::get('/contact', fn()=> view('contact'))->name('contact');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');