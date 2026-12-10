<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProductRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $fields = [
            '_team_members_json' => 'team_members',
            '_source_links_json' => 'source_links',
            '_demo_links_json' => 'demo_links',
            '_tech_stack_json' => 'tech_stack',
            '_hardware_components_json' => 'hardware_components',
        ];
        $data = [];

        foreach ($fields as $input => $field) {
            if (! $this->exists($input)) {
                continue;
            }

            $value = $this->input($input);
            if (! is_string($value)) {
                $data[$field] = $value;
                continue;
            }

            $decoded = json_decode($value, true);
            $data[$field] = json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
        }

        if ($data !== []) {
            $this->merge($data);
        }
    }

    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? ['sometimes'] : [];

        return [
            'name' => [...$presence, 'required', 'string', 'max:255'],
            'technology_category' => [...$presence, 'required', Rule::exists('categories', 'name')],
            'product_form' => [...$presence, 'required', Rule::in(Product::PRODUCT_FORMS)],
            'development_status' => [...$presence, 'required', Rule::in(Product::DEVELOPMENT_STATUSES)],
            'haki_status' => [...$presence, 'required', Rule::in(Product::HAKI_STATUSES)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'description' => ['nullable', 'string', 'max:20000'],
            'main_function' => ['nullable', 'string', 'max:20000'],
            'how_it_works' => ['nullable', 'string', 'max:20000'],
            'lead_engineer' => ['nullable', 'string', 'max:255'],
            'person_in_charge' => ['nullable', 'string', 'max:255'],
            'affiliation' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
            'haki_type' => ['nullable', 'string', 'max:255'],
            'haki_number' => ['nullable', 'string', 'max:255'],
            'funding_source' => ['nullable', Rule::in(Product::FUNDING_SOURCES)],
            'asset_ownership' => ['nullable', Rule::in(Product::ASSET_OWNERSHIPS)],
            'tech_stack' => ['nullable', 'array:languages,frameworks,tools'],
            'tech_stack.*' => ['array', 'list', 'max:50'],
            'tech_stack.*.*' => ['required', 'string', 'max:255'],
            'hardware_components' => ['nullable', 'array', 'list', 'max:100'],
            'hardware_components.*' => ['required', 'array:name,description'],
            'hardware_components.*.name' => ['required', 'string', 'max:255'],
            'hardware_components.*.description' => ['required', 'string', 'max:5000'],
            'team_members' => ['array', 'list', 'max:100'],
            'team_members.*' => ['required', 'array:name'],
            'team_members.*.name' => ['required', 'string', 'max:255'],
            'source_links' => ['array', 'list', 'max:50'],
            'source_links.*' => ['required', 'url:http,https', 'max:2048', 'distinct'],
            'demo_links' => ['array', 'list', 'max:50'],
            'demo_links.*' => ['required', 'url:http,https', 'max:2048', 'distinct'],
            'manual_book_available' => ['sometimes', 'required', 'boolean'],
            'manual_book_file' => DocumentRequest::fileRules('sometimes'),
            'haki_file' => DocumentRequest::fileRules('sometimes'),
        ];
    }
}
