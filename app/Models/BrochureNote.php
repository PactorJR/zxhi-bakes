<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrochureNote extends Model
{
    protected $fillable = [
        'title',
        'detail',
        'icon_variant',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
