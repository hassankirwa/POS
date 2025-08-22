<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('transaction_id', 100)->unique();
            $table->enum('payment_method', ['cash', 'card', 'mpesa', 'bank_transfer', 'mobile_money'])->default('cash');
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded'])->default('pending');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('KES');
            
            // Gateway specific information
            $table->string('gateway_transaction_id')->nullable(); // External payment gateway ID
            $table->string('gateway_reference')->nullable();
            $table->string('gateway_status')->nullable();
            $table->text('gateway_response')->nullable(); // Store gateway response
            
            // M-Pesa specific fields
            $table->string('mpesa_receipt_number')->nullable();
            $table->string('mpesa_transaction_date')->nullable();
            $table->string('mpesa_phone_number', 15)->nullable();
            $table->string('mpesa_first_name')->nullable();
            $table->string('mpesa_middle_name')->nullable();
            $table->string('mpesa_last_name')->nullable();
            
            // Card payment fields
            $table->string('card_last_four', 4)->nullable();
            $table->string('card_brand')->nullable(); // Visa, Mastercard, etc.
            $table->string('authorization_code')->nullable();
            
            // Cash payment fields
            $table->decimal('cash_received', 10, 2)->nullable();
            $table->decimal('change_given', 10, 2)->nullable();
            
            // Additional transaction details
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable(); // Additional payment data
            $table->string('processed_by')->nullable(); // Admin user who processed
            $table->timestamp('processed_at')->nullable();
            $table->string('failure_reason')->nullable();
            $table->integer('retry_count')->default(0);
            
            $table->timestamps();
            
            // Indexes
            $table->index(['order_id', 'payment_method']);
            $table->index(['status', 'created_at']);
            $table->index('transaction_id');
            $table->index('gateway_transaction_id');
            $table->index('mpesa_receipt_number');
            $table->index(['payment_method', 'status']);
            $table->index('processed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
