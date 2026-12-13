<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductManager;

class TechstackController extends Controller
{
    public function show(Product $product): ProductResource
    {
        return new ProductResource($product->load(['teamMembers', 'links', 'documents']));
    }

    public function update(SaveProductRequest $request, Product $product, ProductManager $manager): ProductResource
    {
        return $this->show($manager->save($product, $request->validated(), $request->user()));
    }
}
