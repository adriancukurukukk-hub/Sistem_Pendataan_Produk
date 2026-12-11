
<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ProductSubmissionController;
use App\Http\Controllers\PublicProductProposalController;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): View {
    return view('public.landing');
})->name('public.home');

Route::redirect('/login', '/admin/login')->name('login');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::get('/katalog/{product}', function (Product $product): View {
    return view('public.product-detail', ['product' => $product->load('teamMembers', 'links')]);
})->name('public.products.show');

Route::get('/ajukan-produk', [PublicProductProposalController::class, 'create'])->name('public.proposals.create');
Route::post('/ajukan-produk', [PublicProductProposalController::class, 'store'])->middleware('throttle:5,1')->name('public.proposals.store');

Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', fn (): View => view('dashboard'))->name('dashboard');
    Route::get('/pengajuan-produk', [PublicProductProposalController::class, 'index'])->name('proposals.index');
    Route::get('/pengajuan-produk/{proposal}', [PublicProductProposalController::class, 'show'])->whereNumber('proposal')->name('proposals.show');
    Route::patch('/pengajuan-produk/{proposal}', [PublicProductProposalController::class, 'update'])->whereNumber('proposal')->name('proposals.update');
    Route::patch('/pengajuan-produk/{proposal}/items', [PublicProductProposalController::class, 'updateItems'])->whereNumber('proposal')->name('proposals.items.update');
    Route::patch('/pengajuan-produk/{proposal}/approvals', [PublicProductProposalController::class, 'updateApprovals'])->whereNumber('proposal')->name('proposals.approvals.update');
    Route::patch('/pengajuan-produk/{proposal}/disbursement', [PublicProductProposalController::class, 'updateDisbursementStatus'])->whereNumber('proposal')->name('proposals.disbursement.update');
    Route::patch('/pengajuan-produk/{proposal}/funds', [PublicProductProposalController::class, 'recordDisbursement'])->whereNumber('proposal')->name('proposals.funds.store');
    Route::post('/pengajuan-produk/{proposal}/send-result', [PublicProductProposalController::class, 'sendResult'])->whereNumber('proposal')->name('proposals.send-result');
    Route::delete('/pengajuan-produk/{proposal}', [PublicProductProposalController::class, 'destroy'])->whereNumber('proposal')->name('proposals.destroy');
    Route::get('/pengajuan-produk/{proposal}/file', [PublicProductProposalController::class, 'file'])->whereNumber('proposal')->name('proposals.file');
});

Route::post('/logout', [AdminAuthController::class, 'destroy'])->middleware(['auth', 'can:admin'])->name('logout');

Route::view('/auth/popup-complete', 'auth.popup-complete')->middleware('auth')->name('auth.popup-complete');

Route::middleware('auth')->group(function (): void {
    Route::get('/pengajuan-produk', [ProductSubmissionController::class, 'index'])
        ->name('pages.product-submissions');
    Route::get('/riwayat-pengajuan', [ProductSubmissionController::class, 'index'])
        ->name('pages.product-submissions.history');
    Route::get('/pengajuan-produk/buat', [ProductSubmissionController::class, 'create'])
        ->name('pages.product-submissions.create');
    Route::post('/pengajuan-produk', [ProductSubmissionController::class, 'store'])
        ->name('product-submissions.store');
    Route::get('/pengajuan-produk/{submission}', [ProductSubmissionController::class, 'show'])
        ->whereNumber('submission')
        ->name('pages.product-submissions.show');
    Route::get('/pengajuan-produk/{submission}/edit', [ProductSubmissionController::class, 'edit'])
        ->whereNumber('submission')
        ->name('pages.product-submissions.edit');
    Route::put('/pengajuan-produk/{submission}', [ProductSubmissionController::class, 'update'])
        ->whereNumber('submission')
        ->name('product-submissions.update');
    Route::get('/pengajuan-produk/{submission}/file/{kind}', [ProductSubmissionController::class, 'file'])
        ->whereNumber('submission')
        ->whereIn('kind', ['image', 'manual-book', 'haki'])
        ->name('product-submissions.file');

    Route::middleware('can:admin')->group(function (): void {
        Route::patch('/pengajuan-produk/{submission}/review', [ProductSubmissionController::class, 'review'])
            ->whereNumber('submission')
            ->name('product-submissions.review');
        Route::post('/pengajuan-produk/{submission}/forward', [ProductSubmissionController::class, 'forward'])
            ->whereNumber('submission')
            ->name('product-submissions.forward');
    });

    Route::middleware('can:admin')->group(function (): void {
        Route::view('/rencana-keuangan', 'finance')
            ->name('pages.finance');
        Route::view('/admin/finance', 'finance')->name('admin.finance');
    });

    Route::view('/pengajuan-keuangan', 'finance')
        ->name('pages.finance.submissions');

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
