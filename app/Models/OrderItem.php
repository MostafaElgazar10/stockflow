<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',

        // Cart snapshot
        'cart_item_id',
        'cart_color_id',
        'cart_size_id',
        'cart_quantity',

        // Product snapshot
        'product_id',
        'product_name',
        'quantity',
        'price',
        'subtotal',
        'color_name',
        'size_name',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function cartItem(): BelongsTo
    {
        return $this->belongsTo(CartItem::class);
    }
}
