<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'sku', 'name', 'price', 'cat', 'rating', 'reviews', 'badge',
        'img', 'img2', 'large', 'desc', 'blurb', 'fabric', 'length', 'weave', 'care',
    ];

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
            'cat'     => $this->cat,
            'rating'  => (int) $this->rating,
            'reviews' => (int) $this->reviews,
            'badge'   => $this->badge ?? '',
            'img'     => $this->img,
            'img2'    => $this->img2 ?? '',
            'large'   => $this->large ?? $this->img,
            'desc'    => $this->desc,
            'blurb'   => $this->blurb,
            'fabric'  => $this->fabric,
            'length'  => $this->length,
            'weave'   => $this->weave,
            'care'    => $this->care,
        ];
    }
}
