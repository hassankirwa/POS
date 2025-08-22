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
        Schema::create('daily_sales_summary', function (Blueprint $table) {
            $table->id();
            $table->date('summary_date')->unique();
            
            // Sales Metrics
            $table->integer('total_orders')->default(0);
            $table->integer('completed_orders')->default(0);
            $table->integer('cancelled_orders')->default(0);
            $table->integer('refunded_orders')->default(0);
            $table->decimal('gross_sales', 12, 2)->default(0.00);
            $table->decimal('net_sales', 12, 2)->default(0.00);
            $table->decimal('total_discounts', 10, 2)->default(0.00);
            $table->decimal('total_tax', 10, 2)->default(0.00);
            $table->decimal('total_refunds', 10, 2)->default(0.00);
            
            // Product Metrics
            $table->integer('total_items_sold')->default(0);
            $table->integer('unique_products_sold')->default(0);
            $table->decimal('average_order_value', 10, 2)->default(0.00);
            $table->decimal('cost_of_goods_sold', 12, 2)->default(0.00);
            $table->decimal('gross_profit', 12, 2)->default(0.00);
            $table->decimal('gross_margin_percentage', 5, 2)->default(0.00);
            
            // Payment Method Breakdown
            $table->decimal('cash_sales', 10, 2)->default(0.00);
            $table->decimal('card_sales', 10, 2)->default(0.00);
            $table->decimal('mpesa_sales', 10, 2)->default(0.00);
            $table->decimal('other_payment_sales', 10, 2)->default(0.00);
            $table->integer('cash_transactions')->default(0);
            $table->integer('card_transactions')->default(0);
            $table->integer('mpesa_transactions')->default(0);
            $table->integer('other_payment_transactions')->default(0);
            
            // Customer Metrics
            $table->integer('new_customers')->default(0);
            $table->integer('returning_customers')->default(0);
            $table->integer('total_customers')->default(0);
            
            // Time-based Metrics
            $table->json('hourly_sales')->nullable(); // Sales breakdown by hour
            $table->time('peak_sales_hour')->nullable();
            $table->decimal('peak_hour_sales', 10, 2)->default(0.00);
            
            // Staff Performance
            $table->json('cashier_performance')->nullable(); // Sales by cashier
            $table->integer('total_cashiers_active')->default(0);
            
            // Inventory Impact
            $table->json('low_stock_items')->nullable(); // Items that went low stock
            $table->json('out_of_stock_items')->nullable(); // Items that went out of stock
            $table->integer('stock_adjustments')->default(0);
            
            // Additional Metrics
            $table->decimal('tips_collected', 10, 2)->default(0.00);
            $table->integer('failed_transactions')->default(0);
            $table->decimal('failed_transaction_amount', 10, 2)->default(0.00);
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Indexes for reporting
            $table->index('summary_date');
            $table->index(['summary_date', 'gross_sales']);
            $table->index(['summary_date', 'total_orders']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_sales_summary');
    }
};
