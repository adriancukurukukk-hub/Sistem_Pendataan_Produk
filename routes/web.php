
<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FinanceAdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductActivityController;
use App\Http\Controllers\ProductSubmissionController;
use App\Http\Controllers\PublicProductProposalController;
use App\Models\Product;
use App\Models\PublicProposalPeriod;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): View {
    $showcaseProducts = Product::query()
        ->whereIn('development_status', ['Prototipe', 'Selesai'])
        ->orderByRaw('LOWER(name) ASC')
        ->orderBy('id')
        ->get([
            'id',
            'name',
            'technology_category',
            'description',
            'main_function',
            'image_path',
            'image_position_x',
            'image_position_y',
            'image_zoom',
        ]);

    $currentProposalNow = now();
    $currentProposalMonth = $currentProposalNow->format('Y-m');
    $currentProposalPeriod = PublicProposalPeriod::query()
        ->withCount('proposals')
        ->where('month', $currentProposalMonth)
        ->first();
    $currentProposalQuota = $currentProposalPeriod?->quota ?? 3;
    $currentProposalCount = $currentProposalPeriod?->proposals_count ?? 0;
    $isProposalPeriodOpen = $currentProposalPeriod?->is_open ?? false;
    $remainingProposalSlots = max(0, $currentProposalQuota - $currentProposalCount);
    $isProposalPeriodUnlimited = $currentProposalPeriod?->is_unlimited ?? false;
    $proposalPeriodState = match (true) {
        $currentProposalPeriod === null => 'unconfigured',
        ! $isProposalPeriodOpen => 'closed',
        $currentProposalPeriod?->starts_at !== null && $currentProposalNow->lt($currentProposalPeriod->starts_at) => 'scheduled',
        $currentProposalPeriod?->ends_at !== null && $currentProposalNow->gte($currentProposalPeriod->ends_at) => 'ended',
        ! $isProposalPeriodUnlimited && $remainingProposalSlots === 0 => 'full',
        default => 'open',
    };
    $canSubmitProposal = $proposalPeriodState === 'open';
    $nextOpenProposalPeriod = PublicProposalPeriod::query()
        ->where('month', '>', $currentProposalMonth)
        ->where('is_open', true)
        ->withCount('proposals')
        ->orderBy('month')
        ->get()
        ->first(fn (PublicProposalPeriod $period): bool =>
            ($period->starts_at === null || $currentProposalNow->lt($period->starts_at))
            && ($period->ends_at === null || $currentProposalNow->lt($period->ends_at))
            && ($period->is_unlimited || $period->proposals_count < $period->quota)
        );
    $nextProposalPeriodMessage = $nextOpenProposalPeriod === null
        ? 'Jadwal periode berikutnya belum tersedia. Silakan cek kembali nanti.'
        : ($nextOpenProposalPeriod->starts_at !== null
            ? 'Periode berikutnya dijadwalkan buka '.$nextOpenProposalPeriod->starts_at->locale('id')->translatedFormat('d F Y, H:i').'.'
            : 'Periode berikutnya direncanakan pada '.\Illuminate\Support\Carbon::createFromFormat('!Y-m', $nextOpenProposalPeriod->month)->locale('id')->translatedFormat('F Y').'; waktu mulai belum ditentukan.');

    return view('public.landing', compact(
        'showcaseProducts',
        'currentProposalMonth',
        'currentProposalPeriod',
        'currentProposalQuota',
        'currentProposalCount',
        'isProposalPeriodUnlimited',
        'proposalPeriodState',
        'remainingProposalSlots',
        'canSubmitProposal',
        'nextOpenProposalPeriod',
        'nextProposalPeriodMessage',
    ));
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

Route::middleware(['auth', 'active', 'can:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/pengguna/{user}', [AdminUserController::class, 'show'])->whereNumber('user')->name('users.show');
    Route::patch('/pengguna/{user}', [AdminUserController::class, 'update'])->whereNumber('user')->name('users.update');
    Route::get('/aktivitas-produk', [ProductActivityController::class, 'index'])->name('activities.index');
    Route::get('/pengajuan-produk/dashboard', [PublicProductProposalController::class, 'management'])->defaults('section', 'dashboard')->name('proposals.dashboard');
    Route::get('/pengajuan-produk/pemeriksaan', [PublicProductProposalController::class, 'management'])->defaults('section', 'review')->name('proposals.review');
    Route::get('/pengajuan-produk/diterima', [PublicProductProposalController::class, 'management'])->defaults('section', 'accepted')->name('proposals.accepted');
    Route::get('/pengajuan-produk/ditolak', [PublicProductProposalController::class, 'management'])->defaults('section', 'rejected')->name('proposals.rejected');
    Route::get('/pengajuan-produk/anggaran', [PublicProductProposalController::class, 'management'])->defaults('section', 'budgets')->name('proposals.budgets');
    Route::get('/pengajuan-produk/periode', [PublicProductProposalController::class, 'management'])->defaults('section', 'periods')->name('proposals.periods');
    Route::get('/pengajuan-produk/arsip', [PublicProductProposalController::class, 'management'])->defaults('section', 'archive')->name('proposals.archive');
    Route::put('/pengajuan-produk/periode', [PublicProductProposalController::class, 'savePeriod'])->name('proposals.periods.save');
    Route::get('/pengajuan-produk', [PublicProductProposalController::class, 'index'])->name('proposals.index');
    Route::get('/pengajuan-produk/notifikasi', [PublicProductProposalController::class, 'pendingCount'])->name('proposals.pending-count');
    Route::patch('/pengajuan-produk/{proposal}/mulai-pemeriksaan', [PublicProductProposalController::class, 'startReview'])->whereNumber('proposal')->name('proposals.review.start');
    Route::patch('/pengajuan-produk/{proposal}/arsip', [PublicProductProposalController::class, 'archive'])->whereNumber('proposal')->name('proposals.archive.store');
    Route::patch('/pengajuan-produk/{proposal}/pendaftaran', [PublicProductProposalController::class, 'updateRegistration'])->whereNumber('proposal')->name('proposals.registration.update');
    Route::get('/pengajuan-produk/{proposal}', [PublicProductProposalController::class, 'show'])->whereNumber('proposal')->name('proposals.show');
    Route::patch('/pengajuan-produk/{proposal}/detail', [PublicProductProposalController::class, 'updateDetails'])->whereNumber('proposal')->name('proposals.details.update');
    Route::patch('/pengajuan-produk/{proposal}', [PublicProductProposalController::class, 'update'])->whereNumber('proposal')->name('proposals.update');
    Route::patch('/pengajuan-produk/{proposal}/items', [PublicProductProposalController::class, 'updateItems'])->whereNumber('proposal')->name('proposals.items.update');
    Route::patch('/pengajuan-produk/{proposal}/approvals', [PublicProductProposalController::class, 'updateApprovals'])->whereNumber('proposal')->name('proposals.approvals.update');
    Route::post('/pengajuan-produk/{proposal}/send-result', [PublicProductProposalController::class, 'sendResult'])->whereNumber('proposal')->name('proposals.send-result');
    Route::get('/pengajuan-produk/{proposal}/file', [PublicProductProposalController::class, 'file'])->whereNumber('proposal')->name('proposals.file');
});

Route::post('/logout', [AdminAuthController::class, 'destroy'])->middleware(['auth', 'can:admin'])->name('logout');

Route::view('/auth/popup-complete', 'auth.popup-complete')->middleware('auth')->name('auth.popup-complete');

Route::middleware(['auth', 'active'])->group(function (): void {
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
        Route::get('/pengajuan-produk/laporan/{format}', [ProductSubmissionController::class, 'export'])
            ->whereIn('format', ['xlsx', 'pdf', 'print'])
            ->name('product-submissions.export');
        Route::patch('/pengajuan-produk/{submission}/review', [ProductSubmissionController::class, 'review'])
            ->whereNumber('submission')
            ->name('product-submissions.review');
        Route::post('/pengajuan-produk/{submission}/forward', [ProductSubmissionController::class, 'forward'])
            ->whereNumber('submission')
            ->name('product-submissions.forward');
    });

    Route::middleware('can:admin')->group(function (): void {
        Route::get('/rencana-keuangan', [FinanceAdminController::class, 'page'])
            ->name('pages.finance');
        Route::get('/admin/finance', [FinanceAdminController::class, 'page'])->name('admin.finance');
    });

    Route::view('/pengajuan-keuangan', 'finance')
        ->name('pages.finance.submissions');

    Route::middleware('can:admin')->group(function (): void {
        Route::get('/produk', [ProductController::class, 'page'])
            ->name('pages.products');

        Route::get('/kategori', [CategoryController::class, 'page'])
            ->name('pages.categories');

        Route::get('/identitas', [ProductController::class, 'identityPage'])
            ->name('pages.product.identity');

        Route::get('/techstack', [ProductController::class, 'techstackPage'])
            ->name('pages.techstack');
        Route::get('/Techstack', [ProductController::class, 'techstackPage']);

        Route::get('/legalitas', [ProductController::class, 'legalityPage'])
            ->name('pages.legalitas');
        Route::get('/Legalitas', [ProductController::class, 'legalityPage']);
    });
});
