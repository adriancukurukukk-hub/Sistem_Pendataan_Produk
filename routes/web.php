
<?php

use Illuminate\Support\Facades\Route;

// Dashboard
Route::view('/', 'dashboard')
    ->name('pages.dashboard');

// Data Produk
Route::view('/produk', 'products')
    ->name('pages.products');

// Kategori
Route::view('/kategori', 'categories')
    ->name('pages.categories');

// Identitas Produk
Route::view('/identitas', 'identitasproduk')
    ->name('pages.product.identity');

// Techstack
Route::view('/techstack', 'partials.techstack')
    ->name('pages.techstack');
Route::view('/Techstack', 'partials.techstack');

// Legalitas
Route::view('/legalitas', 'partials.legalitas')
    ->name('pages.legalitas');
Route::view('/Legalitas', 'partials.legalitas');
