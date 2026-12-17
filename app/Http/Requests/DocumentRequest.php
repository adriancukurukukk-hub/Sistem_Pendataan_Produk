<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest
{
    public function rules(): array
    {
        return ['file' => self::fileRules()];
    }

    public static function fileRules(string ...$presence): array
    {
        return [...$presence, 'required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp', 'max:10240'];
    }
}
