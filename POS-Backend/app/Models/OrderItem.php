<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_sku',
        'unit_price',
        'cost_price',
        'quantity',
        'line_total',
        'discount_amount',
        'discount_type',
        'discount_value',
        'tax_rate',
        'tax_amount',
        'notes',
        'product_options'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'quantity' => 'integer',
        'line_total' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'product_options' => 'array'
    ];

    /**
     * Get the order that this item belongs to
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the product that this item represents
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
