<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class DocumentRequest extends FormRequest
{
    public function rules(): array
    {
        return ['file' => self::fileRules()];
    }

    public static function fileRules(string ...$presence): array
    {
        return [...$presence, 'required', File::types(['pdf'])->max(10 * 1024), 'extensions:pdf'];
    }
}
