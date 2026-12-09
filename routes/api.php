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
Route::get('products', [ProductController::class, 'index'])->name('products.index');
Route::get('products/{product}', [ProductController::class, 'show'])
    ->whereNumber('product')
    ->name('products.show');
Route::get('products/{product}/documents/{kind}', [ProductDocumentController::class, 'show'])
    ->whereNumber('product')
    ->whereIn('kind', ProductDocument::KINDS)
    ->name('products.documents.show');

Route::middleware(['web', 'auth'])->group(function (): void {
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('products', ProductController::class)->except(['index', 'show']);

    Route::get('products/{product}/identity', [IdentityController::class, 'show'])
        ->name('products.identity.show');
    Route::patch('products/{product}/identity', [IdentityController::class, 'update'])
        ->name('products.identity.update');

    Route::get('products/{product}/techstack', [TechstackController::class, 'show'])
        ->name('products.techstack.show');
    Route::patch('products/{product}/techstack', [TechstackController::class, 'update'])
        ->name('products.techstack.update');

    Route::get('products/{product}/legality', [LegalityController::class, 'show'])
        ->name('products.legality.show');
    Route::patch('products/{product}/legality', [LegalityController::class, 'update'])
        ->name('products.legality.update');

    Route::prefix('products/{product}/documents/{kind}')
        ->whereNumber('product')
        ->whereIn('kind', ProductDocument::KINDS)
        ->name('products.documents.')
        ->controller(ProductDocumentController::class)
        ->group(function (): void {
            Route::post('/', 'store')->name('store');
            Route::delete('/', 'destroy')->name('destroy');
        });
});
