<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'item_no', 'category_id', 'name', 'description', 'slug', 'page_title',
        'price', 'image', 'image_title', 'discounted_price', 'quantity', 'sku', 'status',
        'is_featured', 'is_new',
        'rating', 'reviews', 'badge', 'img2', 'large', 'blurb', 'fabric', 'length', 'weave', 'care',
    ];

    protected $casts = [
        'category_id'      => 'integer',
        'price'            => 'float',
        'discounted_price' => 'float',
        'quantity'         => 'integer',
        'rating'           => 'integer',
        'reviews'          => 'integer',
        'status'           => 'integer',
        'is_featured'      => 'boolean',
        'is_new'           => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('id');
    }

    /**
     * Shape matching the original products.js PRODUCTS entries,
     * so script.js keeps working unchanged.
     */
    public function toCatalog(): array
    {
        return [
            'id'      => $this->sku,
            'name'    => $this->name,
            'price'   => (int) $this->price,
            'cat'     => $this->category?->slug ?? '',
            'rating'  => (int) $this->rating,
            'reviews' => (int) $this->reviews,
            'badge'   => $this->badge ?? '',
            'img'     => $this->image,
            'img2'    => $this->img2 ?? '',
            'large'   => $this->large ?? $this->image,
            'desc'    => $this->description,
            'blurb'   => $this->blurb,
            'fabric'  => $this->fabric,
            'length'  => $this->length,
            'weave'   => $this->weave,
            'care'    => $this->care,
            'gallery' => $this->images->pluck('image')->filter()->values()->all(),
        ];
    }
}
