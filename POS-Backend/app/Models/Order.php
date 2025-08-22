<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'admin_user_id',
        'status',
        'order_type',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_address',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'currency',
        'discount_type',
        'discount_value',
        'discount_reason',
        'payment_status',
        'paid_amount',
        'change_amount',
        'notes',
        'reference_number',
        'metadata',
        'completed_at'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'change_amount' => 'decimal:2',
        'metadata' => 'array',
        'completed_at' => 'datetime'
    ];

    /**
     * Get the order items for this order
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the payment transactions for this order
     */
    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class);
    }

    /**
     * Get the admin user who created this order
     */
    public function adminUser(): BelongsTo
    {
        return $this->belongsTo(AdminUser::class);
    }

    /**
     * Get the primary payment method for this order
     */
    public function getPrimaryPaymentMethodAttribute(): ?string
    {
        $transaction = $this->paymentTransactions()
            ->where('status', 'completed')
            ->orderBy('created_at', 'desc')
            ->first();
        
        return $transaction?->payment_method;
    }
}
