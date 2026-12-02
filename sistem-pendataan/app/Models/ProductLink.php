<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductLink extends Model
{
    public $timestamps = false;

    protected $fillable = ['kind', 'url'];
}
