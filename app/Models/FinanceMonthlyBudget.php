<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceMonthlyBudget extends Model
{
    protected $fillable = ['month', 'amount'];

    protected function casts(): array
    {
        return ['month' => 'integer', 'amount' => 'decimal:2'];
    }

    public function annualBudget(): BelongsTo
    {
        return $this->belongsTo(FinanceAnnualBudget::class, 'finance_annual_budget_id');
    }
}
