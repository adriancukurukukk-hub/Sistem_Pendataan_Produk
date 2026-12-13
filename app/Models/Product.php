<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    public const PRODUCT_FORMS = ['Web', 'Mobile', 'Sistem Informasi', 'Perangkat/Robot', 'Lainnya'];

    public const HARDWARE_FORM = 'Perangkat/Robot';

    public const DEVELOPMENT_STATUSES = ['Konsep', 'Prototipe', 'Uji Coba', 'Revisi', 'Belum Selesai', 'Selesai', 'Tidak Aktif'];

    public const IN_DEVELOPMENT_STATUSES = ['Konsep', 'Prototipe', 'Uji Coba', 'Revisi', 'Belum Selesai'];

    public const HAKI_STATUSES = ['Belum Diajukan', 'Dalam Pengajuan', 'Terdaftar'];

    public const FUNDING_SOURCES = ['Mandiri', 'AI Center'];

    public const ASSET_OWNERSHIPS = ['Kampus', 'Pribadi', 'Bersama'];

    protected $fillable = [
        'name', 'technology_category', 'product_form', 'image_path', 'image_position_x', 'image_position_y', 'image_zoom', 'description', 'main_function', 'how_it_works',
        'lead_engineer', 'person_in_charge', 'affiliation', 'start_date', 'end_date', 'development_status',
        'tech_stack', 'hardware_components', 'haki_status', 'haki_type', 'haki_number', 'funding_source',
        'asset_ownership',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date:Y-m-d',
            'end_date' => 'date:Y-m-d',
            'tech_stack' => 'array',
            'hardware_components' => 'array',
            'image_zoom' => 'decimal:2',
        ];
    }

    public function scopeHardware(Builder $query): void
    {
        $query->where('product_form', self::HARDWARE_FORM);
    }

    public function scopeSoftware(Builder $query): void
    {
        $query->where('product_form', '!=', self::HARDWARE_FORM);
    }

    public function scopeInDevelopment(Builder $query): void
    {
        $query->whereIn('development_status', self::IN_DEVELOPMENT_STATUSES);
    }

    public function teamMembers(): HasMany
    {
        return $this->hasMany(ProductTeamMember::class)->orderBy('id');
    }

    public function links(): HasMany
    {
        return $this->hasMany(ProductLink::class)->orderBy('id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ProductDocument::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ProductActivity::class)->latest();
    }

    public function submission(): HasOne
    {
        return $this->hasOne(ProductSubmission::class);
    }
}
