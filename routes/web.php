<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('pages.dashboard');
Route::view('/produk', 'products')->name('pages.products');
Route::view('/kategori', 'categories')->name('pages.categories');
