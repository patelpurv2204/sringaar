<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_reference',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'payment_method',
        'razorpay_payment_id',
        'razorpay_order_id',
        'razorpay_signature',
        'amount',
        'status',
        'notes',
        'items',
    ];

    protected $casts = [
        'amount' => 'integer',
        'items'  => 'array',
    ];

    /** Purchased lines: [{sku, name, qty, price}, …]. */
    public function lines(): array
    {
        return $this->items['lines'] ?? [];
    }

    /**
     * Orders belong to the user who placed them, matched by the
     * customer_email stored at checkout time.
     */
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'customer_email', 'email');
    }
}
