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
        Schema::create('receipt_settings', function (Blueprint $table) {
            $table->id();
            
            // Receipt Template Settings
            $table->string('template_name', 100)->default('default');
            $table->enum('paper_size', ['58mm', '80mm', 'A4', 'letter'])->default('80mm');
            $table->integer('paper_width')->default(80); // in mm
            $table->string('font_family', 50)->default('Arial');
            $table->integer('font_size')->default(12);
            $table->boolean('print_logo')->default(true);
            $table->string('logo_position', 20)->default('center'); // left, center, right
            $table->integer('logo_width')->default(200); // in pixels
            $table->integer('logo_height')->default(100); // in pixels
            
            // Header Settings
            $table->text('header_text')->nullable();
            $table->boolean('show_business_name')->default(true);
            $table->boolean('show_business_address')->default(true);
            $table->boolean('show_business_phone')->default(true);
            $table->boolean('show_business_email')->default(true);
            $table->boolean('show_tax_number')->default(true);
            $table->text('custom_header')->nullable();
            
            // Order Information Settings
            $table->boolean('show_order_number')->default(true);
            $table->boolean('show_order_date')->default(true);
            $table->boolean('show_cashier_name')->default(true);
            $table->boolean('show_customer_info')->default(true);
            $table->string('date_format', 20)->default('Y-m-d H:i:s');
            
            // Product Line Settings
            $table->boolean('show_product_sku')->default(false);
            $table->boolean('show_product_description')->default(true);
            $table->boolean('show_unit_price')->default(true);
            $table->boolean('show_line_total')->default(true);
            $table->boolean('show_tax_details')->default(true);
            $table->integer('product_name_length')->default(25); // Character limit
            
            // Totals Section Settings
            $table->boolean('show_subtotal')->default(true);
            $table->boolean('show_discount')->default(true);
            $table->boolean('show_tax_breakdown')->default(true);
            $table->boolean('show_payment_method')->default(true);
            $table->boolean('show_change_amount')->default(true);
            
            // Footer Settings
            $table->text('footer_text')->nullable();
            $table->boolean('show_return_policy')->default(true);
            $table->text('return_policy_text')->nullable();
            $table->boolean('show_thank_you_message')->default(true);
            $table->string('thank_you_message')->default('Thank you for your business!');
            $table->text('custom_footer')->nullable();
            
            // Barcode/QR Code Settings
            $table->boolean('show_barcode')->default(false);
            $table->enum('barcode_type', ['code128', 'qr_code'])->default('code128');
            $table->string('barcode_position', 20)->default('center');
            $table->integer('barcode_width')->default(200);
            $table->integer('barcode_height')->default(50);
            
            // Print Settings
            $table->boolean('auto_print')->default(false);
            $table->boolean('auto_cut_paper')->default(true);
            $table->boolean('open_cash_drawer')->default(true);
            $table->integer('copies_to_print')->default(1);
            $table->boolean('print_duplicate_receipt')->default(false);
            
            // Margins and Spacing
            $table->integer('margin_top')->default(5); // in mm
            $table->integer('margin_bottom')->default(5); // in mm
            $table->integer('margin_left')->default(5); // in mm
            $table->integer('margin_right')->default(5); // in mm
            $table->integer('line_spacing')->default(1); // multiplier
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipt_settings');
    }
};
