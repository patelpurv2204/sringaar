<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'item_no', 'name', 'heading', 'parent_id', 'description',
        'full_description', 'image', 'image_title', 'page_title', 'slug', 'status',
    ];

    protected $casts = [
        'item_no'   => 'integer',
        'parent_id' => 'integer',
        'status'    => 'integer',
    ];

    public function scopeOrdered($query)
    {
        return $query->where('status', 1)->orderBy('item_no')->orderBy('id');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
