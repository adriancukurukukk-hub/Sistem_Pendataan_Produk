<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceItem extends Model
{
    protected $fillable = ['name', 'price', 'description'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2'];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(FinanceSubmission::class, 'finance_submission_id');
    }
}
