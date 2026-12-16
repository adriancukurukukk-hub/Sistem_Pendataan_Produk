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
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function page(ListCategoriesRequest $request): View
    {
        $filters = ['per_page' => 10, 'sort' => 'name', 'direction' => 'asc', ...$request->validated()];
        $initialCategoryPage = CategoryResource::collection(
            $this->buildCategoryQuery($filters)
                ->paginate($filters['per_page'])
                ->appends($filters),
        )->response($request)->getData(true);

        return view('categories', [
            'initialCategoryPage' => $initialCategoryPage,
        ]);
    }

    public function index(ListCategoriesRequest $request): AnonymousResourceCollection
    {
        $filters = $request->validated();
        $query = $this->buildCategoryQuery($filters);

        return CategoryResource::collection($query->paginate($filters['per_page'] ?? 15)->appends($filters));
    }

    /** @param array<string, mixed> $filters */
    private function buildCategoryQuery(array $filters): Builder
    {
        $query = Category::withCount('products');

        if (filled($filters['search'] ?? null)) {
            $term = $filters['search'];
            $query->where(function (Builder $query) use ($term): void {
                $query->whereLike('name', "%{$term}%")
                    ->orWhereLike('description', "%{$term}%");
            });
        }

        $sortField = $filters['sort'] ?? 'name';
        $sortDirection = $filters['direction'] ?? 'asc';
        $query->orderBy($sortField, $sortDirection)->orderBy('id');

        return $query;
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
