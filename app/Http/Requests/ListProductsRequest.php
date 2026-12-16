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
            'technology_category' => [Rule::exists('categories', 'name')],
            'product_form' => [Rule::in(Product::PRODUCT_FORMS)],
            'development_status' => [Rule::in(Product::DEVELOPMENT_STATUSES)],
            'product_type' => [Rule::in(['hardware', 'software'])],
            'in_development' => ['boolean'],
            'sort' => ['nullable', Rule::in(['name', 'created_at'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            ...($this->user()?->isAdministrator() ? [
                'haki_status' => [Rule::in(Product::HAKI_STATUSES)],
                'funding_source' => [Rule::in(Product::FUNDING_SOURCES)],
                'asset_ownership' => [Rule::in(Product::ASSET_OWNERSHIPS)],
            ] : []),
            'page' => ['integer', 'min:1', 'max:1000000'],
            'per_page' => ['integer', 'between:1,100'],
        ];
    }
}
