<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinanceSubmission extends Model
{
    protected $fillable = [
        'finance_period_id',
        'user_id',
        'slot',
        'amount',
        'approved_unit',
        'approved_finance',
        'approved_foundation',
        'approved_unit_by',
        'approved_unit_at',
        'approved_finance_by',
        'approved_finance_at',
        'approved_foundation_by',
        'approved_foundation_at',
        'disbursement_status',
        'state',
        'submitted_at',
        'returned_at',
        'return_note',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'approved_unit' => 'boolean',
            'approved_finance' => 'boolean',
            'approved_foundation' => 'boolean',
            'approved_unit_at' => 'datetime',
            'approved_finance_at' => 'datetime',
            'approved_foundation_at' => 'datetime',
            'submitted_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(FinancePeriod::class, 'finance_period_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(FinanceItem::class, 'finance_submission_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(FinanceActivityLog::class, 'finance_submission_id')->latest();
    }

    public function hasAllApprovals(): bool
    {
        return $this->approved_unit && $this->approved_finance && $this->approved_foundation;
    }
}
