<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceExpense extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'transaction_number', 'public_product_proposal_id', 'item_name', 'description', 'quantity',
        'unit_price', 'total_amount', 'expense_date', 'period', 'receipt_path', 'receipt_name',
        'status', 'created_by', 'updated_by', 'product_id', 'product_name', 'activity_name', 'category', 'source',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'expense_date' => 'date:Y-m-d',
        ];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(PublicProductProposal::class, 'public_product_proposal_id');
    }
}
