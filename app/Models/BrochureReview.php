<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrochureReview extends Model
{
    protected $fillable = [
        'customer_name',
        'location',
        'favorite_treat',
        'rating',
        'message',
        'is_approved',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean',
    ];
}
