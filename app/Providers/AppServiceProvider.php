<?php

namespace App\Providers;

use App\Models\PublicProductProposal;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('admin', fn (User $user): bool => $user->isAdministrator());

        View::composer('partials.sidebar', function (ViewInstance $view): void {
            $user = auth()->user();
            $pendingProposalCount = $user?->isAdministrator()
                ? PublicProductProposal::query()->where('status', 'pending')->whereNull('archived_at')->count()
                : 0;

            $view->with('pendingProposalCount', $pendingProposalCount);
        });
    }
}
