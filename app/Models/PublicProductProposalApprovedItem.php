<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicProductProposalApprovedItem extends Model
{
    protected $fillable = ['public_product_proposal_item_id', 'name', 'quantity', 'unit_price', 'total_amount', 'description'];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'unit_price' => 'decimal:2', 'total_amount' => 'decimal:2'];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(PublicProductProposal::class, 'public_product_proposal_id');
    }
}
