<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinancePeriod extends Model
{
    protected $fillable = ['month'];

    public function submissions(): HasMany
    {
        return $this->hasMany(FinanceSubmission::class)->orderBy('slot');
    }
}
