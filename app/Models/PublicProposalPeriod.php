<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PublicProposalPeriod extends Model
{
    protected $fillable = ['month', 'quota', 'is_open'];

    protected function casts(): array
    {
        return ['quota' => 'integer', 'is_open' => 'boolean'];
    }

    public function proposals(): HasMany
    {
        return $this->hasMany(PublicProductProposal::class)->orderBy('slot');
    }
}
