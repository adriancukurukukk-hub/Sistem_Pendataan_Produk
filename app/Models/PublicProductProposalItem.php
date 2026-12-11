<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicProductProposalItem extends Model
{
    protected $fillable = ['name', 'requested_amount', 'description', 'approved', 'approved_amount'];

    protected function casts(): array
    {
        return ['requested_amount' => 'decimal:2', 'approved' => 'boolean', 'approved_amount' => 'decimal:2'];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(PublicProductProposal::class, 'public_product_proposal_id');
    }
}
