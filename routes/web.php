
<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')
    ->name('pages.dashboard');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1,login')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1,register')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::view('/rencana-keuangan', 'finance')
        ->name('pages.finance');

    Route::middleware('can:admin')->group(function (): void {
        Route::view('/produk', 'products')
            ->name('pages.products');

        Route::view('/kategori', 'categories')
            ->name('pages.categories');

        Route::view('/identitas', 'identitasproduk')
            ->name('pages.product.identity');

        Route::view('/techstack', 'partials.techstack')
            ->name('pages.techstack');
        Route::view('/Techstack', 'partials.techstack');

        Route::view('/legalitas', 'partials.legalitas')
            ->name('pages.legalitas');
        Route::view('/Legalitas', 'partials.legalitas');
    });
});
