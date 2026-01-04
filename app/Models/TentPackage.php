<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentPackage extends Model
{
    protected $table = 'tent_packages';

    protected $fillable = [
        'name',
        'slug',
        'price',
        'unit',
        'facilities',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
