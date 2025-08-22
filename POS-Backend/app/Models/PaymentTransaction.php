<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'order_id',
        'transaction_id',
        'payment_method',
        'status',
        'amount',
        'currency',
        'gateway_transaction_id',
        'gateway_reference',
        'gateway_status',
        'gateway_response',
        'mpesa_receipt_number',
        'mpesa_transaction_date',
        'mpesa_phone_number',
        'mpesa_first_name',
        'mpesa_middle_name',
        'mpesa_last_name',
        'card_last_four',
        'card_brand',
        'authorization_code',
        'cash_received',
        'change_given',
        'notes',
        'metadata',
        'processed_by',
        'processed_at',
        'failure_reason',
        'retry_count'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'cash_received' => 'decimal:2',
        'change_given' => 'decimal:2',
        'metadata' => 'array',
        'processed_at' => 'datetime',
        'retry_count' => 'integer'
    ];

    /**
     * Get the order that this payment belongs to
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
