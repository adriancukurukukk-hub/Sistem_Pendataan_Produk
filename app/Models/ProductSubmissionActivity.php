<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSubmissionActivity extends Model
{
    protected $fillable = ['actor_id', 'actor_name', 'event', 'note', 'details'];

    protected function casts(): array
    {
        return ['details' => 'array'];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(ProductSubmission::class, 'product_submission_id');
    }
}
