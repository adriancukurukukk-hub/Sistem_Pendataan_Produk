<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListProductsRequest;
use App\Http\Requests\SaveProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function page(ListProductsRequest $request): View
    {
        $filters = [
            'per_page' => 10,
            'sort' => 'created_at',
            'direction' => 'desc',
            ...$request->validated(),
        ];
        $initialProductPage = ProductResource::collection(
            $this->buildProductQuery($filters, $request)
                ->paginate($filters['per_page'])
                ->appends($filters),
        )->response($request)->getData(true);

        return view('products', [
            'initialProductPage' => $initialProductPage,
            'initialCategoryNames' => Category::query()->orderBy('name')->pluck('name')->all(),
        ]);
    }

    public function identityPage(ListProductsRequest $request): View
    {
        $filters = Arr::only($request->validated(), ['search']);
        $filters['per_page'] = 10;
        $initialProductPage = ProductResource::collection(
            $this->buildProductQuery($filters, $request)
                ->paginate($filters['per_page'])
                ->appends($filters),
        )->response($request)->getData(true);

        return view('identitasproduk', [
            'initialProductPage' => $initialProductPage,
        ]);
    }

    public function techstackPage(ListProductsRequest $request): View
    {
        $filters = ['per_page' => 10, 'sort' => 'created_at', 'direction' => 'desc', ...$request->validated()];
        $initialProductPage = ProductResource::collection(
            $this->buildProductQuery($filters, $request)
                ->paginate($filters['per_page'])
                ->appends($filters),
        )->response($request)->getData(true);

        return view('partials.techstack', [
            'initialProductPage' => $initialProductPage,
            'initialFilters' => ['search' => $filters['search'] ?? ''],
        ]);
    }

    public function legalityPage(ListProductsRequest $request): View
    {
        $filters = ['per_page' => 10, 'sort' => 'created_at', 'direction' => 'desc', ...$request->validated()];
        $initialProductPage = ProductResource::collection(
            $this->buildProductQuery($filters, $request)
                ->paginate($filters['per_page'])
                ->appends($filters),
        )->response($request)->getData(true);

        return view('partials.legalitas', [
            'initialProductPage' => $initialProductPage,
            'initialFilters' => [
                'search' => $filters['search'] ?? '',
                'status' => $filters['haki_status'] ?? '',
            ],
        ]);
    }

    public function index(ListProductsRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();
        $query = $this->buildProductQuery($filters, $request);

        return ProductResource::collection($query->paginate($filters['per_page'] ?? 15)->appends($filters));
    }

    /** @param array<string, mixed> $filters */
    private function buildProductQuery(array $filters, Request $request): Builder
    {
        $query = Product::with(['teamMembers', 'links', 'documents']);
        foreach (Arr::except($filters, ['search', 'page', 'per_page', 'product_type', 'in_development', 'sort', 'direction']) as $field => $value) {
            $query->where($field, $value);
        }

        match ($filters['product_type'] ?? null) {
            'hardware' => $query->hardware(),
            'software' => $query->software(),
            default => null,
        };

        if ($request->boolean('in_development')) {
            $query->inDevelopment();
        }

        if (filled($filters['search'] ?? null)) {
            $term = $filters['search'];
            $query->where(function (Builder $query) use ($term): void {
                $query->whereLike('name', "%{$term}%")
                    ->orWhereLike('description', "%{$term}%")
                    ->orWhereLike('affiliation', "%{$term}%");
            });
        }

        $sortField = $filters['sort'] ?? 'id';
        $sortDirection = $filters['direction'] ?? 'desc';
        $query->orderBy($sortField, $sortDirection)->orderByDesc('id');

        return $query;
    }

    public function store(SaveProductRequest $request, ProductManager $manager): ProductResource
    {
        return $this->show($manager->save(new Product, $request->validated(), $request->user()));
    }

    public function show(Product $product): ProductResource
    {
        return new ProductResource($product->load(['teamMembers', 'links', 'documents']));
    }

    public function update(SaveProductRequest $request, Product $product, ProductManager $manager): ProductResource
    {
        return $this->show($manager->save($product, $request->validated(), $request->user()));
    }

    public function destroy(Request $request, Product $product, ProductManager $manager): Response
    {
        $manager->delete($product, $request->user());

        return response()->noContent();
    }
}
