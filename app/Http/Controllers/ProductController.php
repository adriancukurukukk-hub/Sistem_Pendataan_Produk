<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListProductsRequest;
use App\Http\Requests\SaveProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;

class ProductController extends Controller
{
    public function index(ListProductsRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();
        $query = Product::with(['teamMembers', 'links', 'documents']);
        foreach (Arr::except($filters, ['search', 'page', 'per_page', 'product_type', 'in_development']) as $field => $value) {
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

        return ProductResource::collection(
            $query->orderByDesc('id')->paginate($filters['per_page'] ?? 15)->appends($filters),
        );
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
