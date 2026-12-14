<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    protected $fillable = ['image', 'label', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeOrdered($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    /** Label with line break converted to <br> for the hero display. */
    public function getLabelHtmlAttribute(): string
    {
        return nl2br(e($this->label));
    }
}
