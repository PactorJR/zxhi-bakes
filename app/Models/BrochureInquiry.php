<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrochureInquiry extends Model
{
    protected $fillable = [
        'reference_code',
        'customer_name',
        'contact_info',
        'delivery_area',
        'preferred_date',
        'items_json',
        'estimated_total',
        'notes',
    ];

    protected $casts = [
        'items_json' => 'array',
        'estimated_total' => 'float',
    ];
}
