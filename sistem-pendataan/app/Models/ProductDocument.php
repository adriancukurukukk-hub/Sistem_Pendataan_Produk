<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductDocument extends Model
{
    public const KINDS = ['manual-book', 'haki'];

    public $timestamps = false;

    protected $fillable = ['kind', 'path', 'original_name', 'size'];

    protected $hidden = ['path'];

    public function metadata(): array
    {
        return [
            'original_name' => $this->original_name,
            'size' => $this->size,
            'download_url' => route('products.documents.show', [
                'product' => $this->product_id,
                'kind' => $this->kind,
            ], absolute: false),
        ];
    }
}
