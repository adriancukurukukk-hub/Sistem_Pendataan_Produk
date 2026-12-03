<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public const TECHNOLOGY_CATEGORIES = ['AI', 'Machine Learning', 'IoT', 'AIoT', 'Robotika'];

    public const PRODUCT_FORMS = ['Web', 'Mobile', 'Sistem Informasi', 'Perangkat/Robot', 'Lainnya'];

    public const DEVELOPMENT_STATUSES = ['Konsep', 'Prototipe', 'Uji Coba', 'Revisi', 'Belum Selesai', 'Selesai', 'Tidak Aktif'];

    public const HAKI_STATUSES = ['Belum Diajukan', 'Dalam Pengajuan', 'Terdaftar'];

    public const FUNDING_SOURCES = ['Mandiri', 'AI Center'];

    public const ASSET_OWNERSHIPS = ['Kampus', 'Pribadi', 'Bersama'];

    protected $fillable = [
        'name', 'technology_category', 'product_form', 'description', 'main_function', 'how_it_works',
        'lead_engineer', 'person_in_charge', 'affiliation', 'start_date', 'end_date', 'development_status',
        'development_process', 'tech_stack', 'hardware_components', 'haki_status', 'haki_type', 'haki_number',
        'funding_source', 'asset_ownership',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date:Y-m-d',
            'end_date' => 'date:Y-m-d',
            'tech_stack' => 'array',
            'hardware_components' => 'array',
        ];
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
}
