
<?php

use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

// Products
Route::get('/products', function () {
    return view('products.index');
})->name('products.index');

Route::get('/products/create', function () {
    return view('products.create');
})->name('products.create');

Route::get('/products/{product}/edit', function (string $product) {
    return view('products.edit', [
        'productId' => $product
    ]);
})->whereNumber('product')->name('products.edit');

Route::get('/products/{product}', function (string $product) {
    return view('products.show', [
        'productId' => $product
    ]);
})->whereNumber('product')->name('products.show');

// Categories
Route::get('/categories', function () {
    return view('categories.index');
})->name('categories.index');
