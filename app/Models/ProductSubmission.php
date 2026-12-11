<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductSubmission extends Model
{
    public const STATUSES = [
        'waiting_review', 'under_review', 'testing', 'needs_changes', 'approved', 'rejected',
    ];

    protected $fillable = [
        'name', 'technology_category', 'product_form', 'image_path', 'image_position_x', 'image_position_y', 'image_zoom', 'main_function', 'description',
        'how_it_works', 'lead_engineer', 'person_in_charge', 'affiliation', 'start_date', 'end_date',
        'development_status', 'tech_stack', 'hardware_components', 'team_members', 'source_links',
        'demo_links', 'haki_status', 'haki_type', 'haki_number', 'funding_source', 'asset_ownership',
        'manual_book_path', 'manual_book_name', 'manual_book_size', 'haki_file_path', 'haki_file_name',
        'haki_file_size', 'status', 'admin_note', 'completeness_evaluation', 'usefulness_evaluation',
        'feasibility_evaluation', 'testing_result', 'testing_notes', 'problems', 'recommendations',
        'tested_by', 'tested_at', 'reviewed_by', 'reviewed_at', 'forwarded_by', 'forwarded_at', 'product_id',
    ];

    protected function casts(): array
    {
        return [
            'tech_stack' => 'array',
            'hardware_components' => 'array',
            'team_members' => 'array',
            'source_links' => 'array',
            'demo_links' => 'array',
            'start_date' => 'date:Y-m-d',
            'end_date' => 'date:Y-m-d',
            'image_zoom' => 'decimal:2',
            'reviewed_at' => 'datetime',
            'tested_at' => 'datetime',
            'forwarded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function tester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tested_by');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ProductSubmissionActivity::class)->orderBy('created_at');
    }

    public function scopeVisibleTo(Builder $query, User $viewer): Builder
    {
        if (! $viewer->isAdministrator()) {
            $query->where('user_id', $viewer->getKey());
        }

        return $query;
    }
}
