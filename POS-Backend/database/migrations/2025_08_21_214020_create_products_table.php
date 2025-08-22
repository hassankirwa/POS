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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->string('sku', 100)->unique();
            $table->string('barcode', 100)->unique()->nullable();
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
            $table->decimal('price', 10, 2);
            $table->decimal('cost_price', 10, 2)->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->integer('min_stock_level')->default(5);
            $table->string('unit', 20)->default('piece'); // piece, kg, liter, etc.
            $table->string('image_path')->nullable();
            $table->json('images')->nullable(); // Multiple images
            $table->boolean('track_stock')->default(true);
            $table->boolean('is_active')->default(true);
            $table->decimal('tax_rate', 5, 2)->default(0.00);
            $table->text('tags')->nullable(); // Comma-separated tags
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes for performance
            $table->index(['category_id', 'is_active']);
            $table->index(['is_active', 'stock_quantity']);
            $table->index('name');
            $table->index('sku');
            $table->index('barcode');
            $table->index(['price', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
