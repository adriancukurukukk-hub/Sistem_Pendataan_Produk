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
        return [...$presence, 'required', 'file', 'max:10240'];
    }
}
