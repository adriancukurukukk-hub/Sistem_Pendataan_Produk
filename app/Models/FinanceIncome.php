<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceIncome extends Model
{
    use SoftDeletes;

    protected $fillable = ['transaction_number', 'income_date', 'period', 'source_name', 'category', 'amount', 'description', 'receipt_path', 'receipt_name', 'created_by', 'updated_by'];

    protected function casts(): array
    {
        return ['income_date' => 'date:Y-m-d', 'amount' => 'decimal:2'];
    }
}
