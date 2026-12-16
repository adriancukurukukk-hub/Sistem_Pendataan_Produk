<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $perStatus = Product::query()
            ->selectRaw('development_status, count(*) as total')
            ->groupBy('development_status')
            ->pluck('total', 'development_status');

        $initialDashboard = [
            'total' => Product::query()->count(),
            'hardware' => Product::query()->hardware()->count(),
            'software' => Product::query()->software()->count(),
            'in_development' => Product::query()->inDevelopment()->count(),
            'by_status' => collect(Product::DEVELOPMENT_STATUSES)
                ->mapWithKeys(fn (string $status): array => [$status => (int) ($perStatus[$status] ?? 0)])
                ->all(),
            'recent' => Product::query()
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->limit(4)
                ->get(['id', 'name', 'person_in_charge', 'development_status', 'updated_at'])
                ->toArray(),
        ];

        $initialDashboardProducts = ProductResource::collection(
            Product::query()
                ->with(['teamMembers', 'links', 'documents'])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get(),
        )->response()->getData(true)['data'] ?? [];

        return view('dashboard', compact('initialDashboard', 'initialDashboardProducts'));
    }
}
