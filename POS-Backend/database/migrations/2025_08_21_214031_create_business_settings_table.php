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
        Schema::create('business_settings', function (Blueprint $table) {
            $table->id();
            $table->string('business_name');
            $table->text('business_description')->nullable();
            $table->string('business_email')->nullable();
            $table->string('business_phone', 20)->nullable();
            $table->text('business_address')->nullable();
            $table->string('business_logo')->nullable();
            $table->string('tax_number')->nullable();
            $table->string('registration_number')->nullable();
            
            // Financial Settings
            $table->string('currency', 3)->default('KES');
            $table->string('currency_symbol', 5)->default('KSh');
            $table->enum('currency_position', ['before', 'after'])->default('before');
            $table->decimal('default_tax_rate', 5, 2)->default(16.00);
            $table->boolean('tax_inclusive')->default(false);
            
            // Inventory Settings
            $table->integer('low_stock_threshold')->default(10);
            $table->boolean('track_inventory')->default(true);
            $table->boolean('allow_negative_stock')->default(false);
            $table->enum('stock_method', ['fifo', 'lifo', 'average'])->default('fifo');
            
            // Receipt Settings
            $table->string('receipt_header')->nullable();
            $table->string('receipt_footer')->nullable();
            $table->boolean('print_receipt_auto')->default(true);
            $table->boolean('email_receipt_auto')->default(false);
            
            // System Settings
            $table->string('timezone', 50)->default('Africa/Nairobi');
            $table->string('date_format', 20)->default('Y-m-d');
            $table->string('time_format', 10)->default('H:i:s');
            $table->boolean('enable_barcode_scanner')->default(true);
            $table->boolean('enable_sound_effects')->default(true);
            
            // Backup and Security
            $table->boolean('auto_backup')->default(true);
            $table->integer('backup_frequency_days')->default(7);
            $table->boolean('require_password_change')->default(false);
            $table->integer('password_expiry_days')->default(90);
            $table->integer('session_timeout_minutes')->default(120);
            
            $table->timestamps();
            
            // Ensure only one business settings record
            $table->unique(['id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_settings');
    }
};
