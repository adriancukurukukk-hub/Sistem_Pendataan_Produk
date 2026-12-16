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
        $routeName = $this->kind === 'haki'
            ? 'admin.products.documents.show'
            : 'products.documents.show';

        $metadata = [
            'original_name' => $this->original_name,
            'size' => $this->size,
            'download_url' => route($routeName, [
                'product' => $this->product_id,
                'kind' => $this->kind,
            ], absolute: false),
        ];

        if ($this->kind === 'manual-book') {
            $metadata['view_url'] = route('products.documents.show', [
                'product' => $this->product_id,
                'kind' => $this->kind,
                'view' => 'inline',
            ], absolute: false);
        }

        return $metadata;
    }
}
