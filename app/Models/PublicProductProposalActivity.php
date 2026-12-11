<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicProductProposalActivity extends Model
{
    protected $fillable = ['actor_id', 'actor_name', 'event', 'details'];

    protected function casts(): array
    {
        return ['details' => 'array'];
    }

    public function proposal(): BelongsTo
    {
        return $this->belongsTo(PublicProductProposal::class, 'public_product_proposal_id');
    }
}
