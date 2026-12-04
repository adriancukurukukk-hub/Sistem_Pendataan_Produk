<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $perStatus = Product::query()
            ->selectRaw('development_status, count(*) as total')
            ->groupBy('development_status')
            ->pluck('total', 'development_status');

        $recent = Product::query()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get(['id', 'name', 'person_in_charge', 'development_status', 'updated_at']);

        return response()->json(['data' => [
            'total' => Product::count(),
            'hardware' => Product::hardware()->count(),
            'software' => Product::software()->count(),
            'in_development' => Product::inDevelopment()->count(),
            'by_status' => collect(Product::DEVELOPMENT_STATUSES)
                ->mapWithKeys(fn (string $status): array => [$status => (int) ($perStatus[$status] ?? 0)]),
            'recent' => $recent,
        ]]);
    }
}
