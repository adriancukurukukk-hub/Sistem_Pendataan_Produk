<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinanceAnnualBudget extends Model
{
    protected $fillable = ['year', 'total_amount', 'updated_by'];

    protected function casts(): array
    {
        return ['year' => 'integer', 'total_amount' => 'decimal:2'];
    }

    public function monthlyAllocations(): HasMany
    {
        return $this->hasMany(FinanceMonthlyBudget::class)->orderBy('month');
    }
}
