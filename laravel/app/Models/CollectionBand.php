<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionBand extends Model
{
    protected $fillable = [
        'eyebrow', 'title', 'description', 'image',
        'link_url', 'link_text', 'flip', 'sort_order', 'is_active',
    ];

    protected $casts = ['flip' => 'boolean', 'is_active' => 'boolean'];

    public function scopeOrdered($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
