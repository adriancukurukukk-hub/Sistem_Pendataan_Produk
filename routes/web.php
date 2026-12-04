<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('pages.dashboard');
Route::view('/produk', 'products')->name('pages.products');
Route::view('/kategori', 'categories')->name('pages.categories');
Route::view('/identitas', 'identitasproduk')->name('pages.product.identity');
Route::view('/Techstack', 'partials.techstack')->name('pages.Techstack');
Route::view('/Legalitas', 'partials.legalitas')->name('pages.Legality');