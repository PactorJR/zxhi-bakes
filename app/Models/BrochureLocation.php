<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrochureLocation extends Model
{
    protected $fillable = [
        'name',
        'badge',
        'address_line_1',
        'address_line_2',
        'hours',
        'map_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
