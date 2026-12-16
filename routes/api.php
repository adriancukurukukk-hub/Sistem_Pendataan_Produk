<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceAdminController;
use App\Http\Controllers\FinancePlanController;
use App\Http\Controllers\IdentityController;
use App\Http\Controllers\LegalityController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductDocumentController;
use App\Http\Controllers\TechstackController;
use App\Models\ProductDocument;
use Illuminate\Support\Facades\Route;

Route::get('dashboard', DashboardController::class)
    ->middleware(['web', 'auth', 'active', 'can:admin'])
    ->name('dashboard.summary');
Route::get('products', [ProductController::class, 'index'])->name('products.index');
Route::get('products/{product}', [ProductController::class, 'show'])
    ->whereNumber('product')
    ->name('products.show');
Route::get('products/{product}/documents/{kind}', [ProductDocumentController::class, 'show'])
    ->whereNumber('product')
    ->whereIn('kind', ['manual-book'])
    ->name('products.documents.show');

Route::middleware(['web', 'auth', 'active'])->group(function (): void {
    Route::get('finance/history', [FinancePlanController::class, 'history'])
        ->name('finance.history.index');
    Route::get('finance/periods/{month}', [FinancePlanController::class, 'showMonth'])
        ->where('month', '\\d{4}-(0[1-9]|1[0-2])')
        ->name('finance.periods.show');
    Route::post('finance/submissions', [FinancePlanController::class, 'createSubmission'])
        ->name('finance.submissions.store');
    Route::put('finance/submissions/{submission}/items', [FinancePlanController::class, 'updateItems'])
        ->whereNumber('submission')
        ->name('finance.submissions.items.update');
    Route::post('finance/submissions/{submission}/submit', [FinancePlanController::class, 'submit'])
        ->whereNumber('submission')
        ->name('finance.submissions.submit');

    Route::middleware('can:admin')->group(function (): void {
        Route::get('admin/products', [ProductController::class, 'index'])->name('admin.products.index');
        Route::get('admin/products/{product}', [ProductController::class, 'show'])
            ->whereNumber('product')
            ->name('admin.products.show');
        Route::get('admin/products/{product}/documents/{kind}', [ProductDocumentController::class, 'show'])
            ->whereNumber('product')
            ->whereIn('kind', ProductDocument::KINDS)
            ->name('admin.products.documents.show');

        Route::get('finance/admin/workspace', [FinanceAdminController::class, 'workspace'])->name('finance.admin.workspace');
        Route::put('finance/admin/opening-balance', [FinanceAdminController::class, 'saveOpeningBalance'])->name('finance.admin.opening-balance.update');
        Route::get('finance/admin/incomes', [FinanceAdminController::class, 'incomes'])->name('finance.admin.incomes.index');
        Route::get('finance/admin/transactions', [FinanceAdminController::class, 'transactions'])->name('finance.admin.transactions.index');
        Route::post('finance/admin/incomes', [FinanceAdminController::class, 'storeIncome'])->name('finance.admin.incomes.store');
        Route::delete('finance/admin/incomes/{income}', [FinanceAdminController::class, 'destroyIncome'])->whereNumber('income')->name('finance.admin.incomes.destroy');
        Route::post('finance/admin/allocations', [FinanceAdminController::class, 'storeAllocation'])->name('finance.admin.allocations.store');
        Route::put('finance/admin/allocations/{allocation}', [FinanceAdminController::class, 'updateAllocation'])->whereNumber('allocation')->name('finance.admin.allocations.update');
        Route::delete('finance/admin/allocations/{allocation}', [FinanceAdminController::class, 'destroyAllocation'])->whereNumber('allocation')->name('finance.admin.allocations.destroy');
        Route::get('finance/admin/export', [FinanceAdminController::class, 'export'])->name('finance.admin.export');
        Route::get('finance/admin/proposals', [FinanceAdminController::class, 'proposalOptions'])->name('finance.admin.proposals');
        Route::get('finance/admin/overview/{year}', [FinanceAdminController::class, 'overview'])
            ->where('year', '\\d{4}')
            ->name('finance.admin.overview');
        Route::put('finance/admin/budget', [FinanceAdminController::class, 'saveAnnualBudget'])->name('finance.admin.budget.update');
        Route::put('finance/admin/budget/{year}/months/{month}', [FinanceAdminController::class, 'saveMonthlyBudget'])
            ->where(['year' => '\\d{4}', 'month' => '\\d{1,2}'])
            ->name('finance.admin.monthly-budget.update');
        Route::get('finance/admin/expenses', [FinanceAdminController::class, 'expenses'])->name('finance.admin.expenses.index');
        Route::post('finance/admin/expenses', [FinanceAdminController::class, 'storeExpense'])->name('finance.admin.expenses.store');
        Route::get('finance/admin/expenses/{expense}/receipt', [FinanceAdminController::class, 'receipt'])->whereNumber('expense')->name('finance.admin.expenses.receipt');
        Route::get('finance/admin/expenses/{expense}', [FinanceAdminController::class, 'showExpense'])->whereNumber('expense')->name('finance.admin.expenses.show');
        Route::put('finance/admin/expenses/{expense}', [FinanceAdminController::class, 'updateExpense'])->whereNumber('expense')->name('finance.admin.expenses.update');
        Route::delete('finance/admin/expenses/{expense}', [FinanceAdminController::class, 'destroyExpense'])->whereNumber('expense')->name('finance.admin.expenses.destroy');

        Route::get('finance/reports/{year}', [FinancePlanController::class, 'annualReport'])
            ->where('year', '\\d{4}')
            ->name('finance.reports.annual');
        Route::patch('finance/submissions/{submission}/approvals', [FinancePlanController::class, 'updateApprovals'])
            ->whereNumber('submission')
            ->name('finance.submissions.approvals.update');
        Route::patch('finance/submissions/{submission}/disbursement', [FinancePlanController::class, 'updateDisbursementStatus'])
            ->whereNumber('submission')
            ->name('finance.submissions.disbursement.update');
        Route::patch('finance/submissions/{submission}/return', [FinancePlanController::class, 'returnForRevision'])
            ->whereNumber('submission')
            ->name('finance.submissions.return');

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
});
