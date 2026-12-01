<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrochureProduct extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'category',
        'badge',
        'price',
        'unit_label',
        'weight_size',
        'short_description',
        'flavor_notes',
        'allergens',
        'image_path',
        'min_qty',
        'sort_order',
        'is_featured',
        'is_available',
    ];

    protected $casts = [
        'price' => 'float',
        'min_qty' => 'integer',
        'sort_order' => 'integer',
        'is_featured' => 'boolean',
        'is_available' => 'boolean',
    ];

    public function toBrochureArray(string $currency = '₱'): array
    {
        $formattedPrice = fmod($this->price, 1.0) === 0.0
            ? number_format($this->price, 0)
            : number_format($this->price, 2);

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'category' => $this->category,
            'badge' => $this->badge,
            'price' => $this->price,
            'price_display' => "{$currency}{$formattedPrice}/{$this->unit_label}",
            'unit_label' => $this->unit_label,
            'weight_size' => $this->weight_size,
            'short_description' => $this->short_description,
            'flavor_notes' => $this->flavor_notes,
            'allergens' => $this->allergens,
            'image_url' => asset($this->image_path),
            'min_qty' => $this->min_qty,
            'is_featured' => $this->is_featured,
        ];
    }
}
