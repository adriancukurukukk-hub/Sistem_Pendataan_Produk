<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListCategoriesRequest;
use App\Http\Requests\SaveCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class CategoryController extends Controller
{
    public function index(ListCategoriesRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();
        $query = Category::withCount('products');

        if (filled($filters['search'] ?? null)) {
            $term = $filters['search'];
            $query->where(function (Builder $query) use ($term): void {
                $query->whereLike('name', "%{$term}%")
                    ->orWhereLike('description', "%{$term}%");
            });
        }

        return CategoryResource::collection(
            $query->orderBy('name')->paginate($filters['per_page'] ?? 15)->appends($filters),
        );
    }

    public function store(SaveCategoryRequest $request, CategoryManager $manager): CategoryResource
    {
        return new CategoryResource($manager->save(new Category, $request->validated()));
    }

    public function show(Category $category): CategoryResource
    {
        return new CategoryResource($category->loadCount('products'));
    }

    public function update(SaveCategoryRequest $request, Category $category, CategoryManager $manager): CategoryResource
    {
        return new CategoryResource($manager->save($category, $request->validated()));
    }

    public function destroy(Category $category, CategoryManager $manager): Response
    {
        $manager->delete($category);

        return response()->noContent();
    }
}
