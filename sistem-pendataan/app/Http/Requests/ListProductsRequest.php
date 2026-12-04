<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListProductsRequest extends FormRequest
{
    public function validationData(): array
    {
        return $this->query();
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'technology_category' => [Rule::in(Product::TECHNOLOGY_CATEGORIES)],
            'product_form' => [Rule::in(Product::PRODUCT_FORMS)],
            'development_status' => [Rule::in(Product::DEVELOPMENT_STATUSES)],
            'haki_status' => [Rule::in(Product::HAKI_STATUSES)],
            'funding_source' => [Rule::in(Product::FUNDING_SOURCES)],
            'asset_ownership' => [Rule::in(Product::ASSET_OWNERSHIPS)],
            'page' => ['integer', 'min:1', 'max:1000000'],
            'per_page' => ['integer', 'between:1,100'],
        ];
    }
}
