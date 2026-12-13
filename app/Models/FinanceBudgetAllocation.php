<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceBudgetAllocation extends Model
{
    protected $fillable = ['name', 'type', 'category', 'year', 'month', 'product_id', 'product_name', 'amount', 'description', 'created_by', 'updated_by'];

    protected function casts(): array
    {
        return ['year' => 'integer', 'month' => 'integer', 'amount' => 'decimal:2'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
