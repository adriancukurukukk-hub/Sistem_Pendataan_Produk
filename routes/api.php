<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\IdentityController;
use App\Http\Controllers\TechstackController;
use App\Http\Controllers\LegalityController;
use App\Http\Controllers\ProductDocumentController;
use App\Models\ProductDocument;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', DashboardController::class)->name('dashboard.summary');

Route::apiResource('categories', CategoryController::class);

Route::apiResource('products', ProductController::class);

Route::apiResource('products/{product}/identity', IdentityController::class);

Route::apiResource('products/{product}/techstack', TechstackController::class);

Route::apiResource('products/{product}/legality', LegalityController::class);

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
