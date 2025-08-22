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
        Schema::create('product_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->date('analytics_date');
            
            // Sales Performance
            $table->integer('quantity_sold')->default(0);
            $table->decimal('revenue_generated', 10, 2)->default(0.00);
            $table->decimal('profit_generated', 10, 2)->default(0.00);
            $table->integer('orders_count')->default(0); // Number of orders containing this product
            $table->decimal('average_selling_price', 10, 2)->default(0.00);
            $table->decimal('total_discount_given', 10, 2)->default(0.00);
            
            // Inventory Metrics
            $table->integer('stock_level_start')->default(0);
            $table->integer('stock_level_end')->default(0);
            $table->integer('stock_received')->default(0); // New stock added
            $table->integer('stock_adjustments')->default(0); // Manual adjustments
            $table->integer('days_out_of_stock')->default(0);
            $table->boolean('went_out_of_stock')->default(false);
            $table->boolean('went_low_stock')->default(false);
            
            // Performance Rankings
            $table->integer('sales_rank')->nullable(); // Rank by quantity sold
            $table->integer('revenue_rank')->nullable(); // Rank by revenue
            $table->integer('profit_rank')->nullable(); // Rank by profit
            $table->decimal('market_share_percentage', 5, 2)->default(0.00);
            
            // Customer Behavior
            $table->integer('unique_customers')->default(0);
            $table->integer('repeat_customers')->default(0);
            $table->decimal('customer_satisfaction_score', 3, 2)->nullable(); // If review system exists
            $table->integer('returns_count')->default(0);
            $table->decimal('return_rate_percentage', 5, 2)->default(0.00);
            
            // Time-based Analytics
            $table->json('hourly_sales')->nullable(); // Sales breakdown by hour
            $table->time('peak_sales_hour')->nullable();
            $table->integer('peak_hour_quantity')->default(0);
            
            // Pricing Analytics
            $table->decimal('price_at_date', 10, 2);
            $table->decimal('cost_price_at_date', 10, 2)->nullable();
            $table->decimal('margin_percentage', 5, 2)->default(0.00);
            $table->integer('price_changes_count')->default(0);
            $table->decimal('average_discount_percentage', 5, 2)->default(0.00);
            
            // Category Performance
            $table->decimal('category_contribution_percentage', 5, 2)->default(0.00);
            $table->integer('category_rank')->nullable();
            
            // Seasonal Trends
            $table->enum('sales_trend', ['increasing', 'decreasing', 'stable', 'seasonal'])->nullable();
            $table->decimal('trend_percentage', 5, 2)->default(0.00); // +/- percentage change
            $table->integer('days_since_last_sale')->default(0);
            
            // Forecasting Data
            $table->decimal('forecasted_demand', 10, 2)->nullable();
            $table->decimal('demand_variance', 10, 2)->nullable();
            $table->integer('reorder_point')->nullable();
            $table->integer('economic_order_quantity')->nullable();
            
            // Alert Triggers
            $table->boolean('slow_moving_alert')->default(false);
            $table->boolean('fast_moving_alert')->default(false);
            $table->boolean('profit_margin_alert')->default(false);
            $table->boolean('stock_alert_triggered')->default(false);
            
            $table->timestamps();
            
            // Composite unique constraint
            $table->unique(['product_id', 'analytics_date']);
            
            // Indexes for performance
            $table->index(['product_id', 'analytics_date']);
            $table->index(['analytics_date', 'revenue_generated']);
            $table->index(['analytics_date', 'quantity_sold']);
            $table->index(['analytics_date', 'profit_generated']);
            $table->index(['sales_rank', 'analytics_date']);
            $table->index(['revenue_rank', 'analytics_date']);
            $table->index('went_out_of_stock');
            $table->index('slow_moving_alert');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_analytics');
    }
};
