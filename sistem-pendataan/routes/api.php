<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductDocumentController;
use App\Models\ProductDocument;
use Illuminate\Support\Facades\Route;

Route::apiResource('products', ProductController::class);

Route::prefix('products/{product}/documents/{kind}')
    ->whereNumber('product')
    ->whereIn('kind', ProductDocument::KINDS)
    ->name('products.documents.')
    ->controller(ProductDocumentController::class)
    ->group(function (): void {
        Route::get('/', 'show')->name('show');
        Route::post('/', 'store')->name('store');
        Route::delete('/', 'destroy')->name('destroy');
    });
