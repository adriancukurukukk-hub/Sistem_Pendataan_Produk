<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveProductSubmissionRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $values = [];

        foreach (['tech_stack', 'hardware_components', 'team_members', 'source_links', 'demo_links'] as $field) {
            if (! $this->exists("_{$field}_json")) {
                continue;
            }

            $raw = $this->input("_{$field}_json");
            $decoded = is_string($raw) ? json_decode($raw, true) : null;
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $values[$field] = $decoded;
            }
        }

        if ($values !== []) {
            $this->merge($values);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'technology_category' => ['required', Rule::exists('categories', 'name')],
            'product_form' => ['required', Rule::in(Product::PRODUCT_FORMS)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_position_x' => ['nullable', 'integer', 'between:0,100'],
            'image_position_y' => ['nullable', 'integer', 'between:0,100'],
            'image_zoom' => ['nullable', 'numeric', 'between:1,2.5'],
            'main_function' => ['required', 'string', 'max:20000'],
            'description' => ['nullable', 'string', 'max:20000'],
            'how_it_works' => ['nullable', 'string', 'max:20000'],
            'person_in_charge' => ['nullable', 'string', 'max:255'],
            'lead_engineer' => ['nullable', 'string', 'max:255'],
            'affiliation' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', ...($this->filled('start_date') ? ['after_or_equal:start_date'] : [])],
            'development_status' => ['required', Rule::in(Product::DEVELOPMENT_STATUSES)],
            'haki_status' => ['required', Rule::in(Product::HAKI_STATUSES)],
            'haki_type' => ['nullable', 'required_if:haki_status,Terdaftar', 'string', 'max:255'],
            'haki_number' => ['nullable', 'required_if:haki_status,Terdaftar', 'string', 'max:255'],
            'funding_source' => ['nullable', Rule::in(Product::FUNDING_SOURCES)],
            'asset_ownership' => ['nullable', Rule::in(Product::ASSET_OWNERSHIPS)],
            'tech_stack' => ['nullable', 'array:languages,frameworks,tools'],
            'tech_stack.*' => ['array', 'list', 'max:50'],
            'tech_stack.*.*' => ['required', 'string', 'max:255'],
            'hardware_components' => ['nullable', 'array', 'list', 'max:100'],
            'hardware_components.*' => ['required', 'array:name,description'],
            'hardware_components.*.name' => ['required', 'string', 'max:255'],
            'hardware_components.*.description' => ['required', 'string', 'max:5000'],
            'team_members' => ['nullable', 'array', 'list', 'max:100'],
            'team_members.*' => ['required', 'array:name'],
            'team_members.*.name' => ['required', 'string', 'max:255'],
            'source_links' => ['nullable', 'array', 'list', 'max:50'],
            'source_links.*' => ['required', 'url:http,https', 'max:2048', 'distinct'],
            'demo_links' => ['nullable', 'array', 'list', 'max:50'],
            'demo_links.*' => ['required', 'url:http,https', 'max:2048', 'distinct'],
            'manual_book' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp', 'max:10240'],
            'haki_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp', 'max:10240'],
        ];
    }
}
