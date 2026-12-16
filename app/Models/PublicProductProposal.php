<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PublicProductProposal extends Model
{
    public const STATUSES = [
        'pending' => 'Menunggu Pemeriksaan',
        'under_review' => 'Sedang Diperiksa',
        'revision_requested' => 'Perlu Revisi',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = [
        'number', 'name', 'email', 'team_leader', 'team_members', 'affiliation', 'study_program', 'semester', 'product_name',
        'description', 'link', 'image_path', 'attachment_path', 'attachment_name', 'status',
        'review_notes', 'approved_budget', 'reviewed_by', 'reviewed_at',
        'phone', 'public_proposal_period_id', 'slot', 'approved_unit', 'approved_unit_by',
        'approved_unit_at', 'approved_unit_note', 'approved_finance', 'approved_finance_by',
        'approved_finance_at', 'approved_finance_note', 'approved_foundation', 'approved_foundation_by',
        'approved_foundation_at', 'approved_foundation_note', 'disbursement_status',
        'disbursed_amount', 'disbursed_at', 'result_attachment_path', 'result_attachment_name',
        'email_status', 'email_sent_at', 'email_error', 'archived_at', 'archive_note', 'registered_product_id',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'semester' => 'integer',
            'approved_budget' => 'decimal:2',
            'approved_unit' => 'boolean',
            'approved_finance' => 'boolean',
            'approved_foundation' => 'boolean',
            'approved_unit_at' => 'datetime',
            'approved_finance_at' => 'datetime',
            'approved_foundation_at' => 'datetime',
            'disbursed_amount' => 'decimal:2',
            'disbursed_at' => 'date:Y-m-d',
            'email_sent_at' => 'datetime',
            'archived_at' => 'datetime',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(PublicProposalPeriod::class, 'public_proposal_period_id');
    }

    public function registeredProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'registered_product_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PublicProductProposalItem::class)->orderBy('id');
    }

    public function approvedItems(): HasMany
    {
        return $this->hasMany(PublicProductProposalApprovedItem::class, 'public_product_proposal_id')->orderBy('id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(PublicProductProposalActivity::class)->latest();
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(FinanceExpense::class);
    }

    public function hasAllApprovals(): bool
    {
        return $this->approved_unit && $this->approved_finance && $this->approved_foundation;
    }
}
