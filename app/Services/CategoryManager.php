<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CategoryManager
{
    /**
     * Products reference a category by name, so renaming a category also renames it on its products.
     */
    public function save(Category $category, array $data): Category
    {
        return DB::transaction(function () use ($category, $data): Category {
            $category = $category->exists ? $this->lock($category) : $category;
            $previousName = $category->exists ? $category->name : null;

            $category->fill($data)->save();

            if ($previousName !== null && $previousName !== $category->name) {
                Product::query()
                    ->where('technology_category', $previousName)
                    ->update(['technology_category' => $category->name]);
            }

            return $category->loadCount('products');
        });
    }

    public function delete(Category $category): void
    {
        DB::transaction(function () use ($category): void {
            $category = $this->lock($category);
            $inUse = Product::query()->where('technology_category', $category->name)->count();

            if ($inUse > 0) {
                throw ValidationException::withMessages([
                    'name' => "Kategori {$category->name} masih dipakai oleh {$inUse} produk. Pindahkan produknya ke kategori lain terlebih dahulu.",
                ]);
            }

            $category->delete();
        });
    }

    private function lock(Category $category): Category
    {
        return Category::query()->lockForUpdate()->findOrFail($category->getKey());
    }
}
