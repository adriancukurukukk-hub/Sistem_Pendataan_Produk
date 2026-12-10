<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceActivityLog extends Model
{
    protected $fillable = [
        'finance_submission_id',
        'actor_id',
        'actor_name',
        'event',
        'details',
    ];

    protected function casts(): array
    {
        return ['details' => 'array'];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(FinanceSubmission::class, 'finance_submission_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
