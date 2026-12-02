<?php

namespace App\Http\Resources;

use App\Models\ProductDocument;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            ...$this->resource->attributesToArray(),
            'team_members' => $this->teamMembers->map->only(['id', 'name']),
            'source_links' => $this->links->where('kind', 'source')->pluck('url'),
            'demo_links' => $this->links->where('kind', 'demo')->pluck('url'),
            'manual_book_available' => $this->documents->contains('kind', 'manual-book'),
            'documents' => $this->documents->mapWithKeys(
                fn (ProductDocument $document): array => [$document->kind => $document->metadata()],
            )->all() ?: (object) [],
        ];
    }
}
