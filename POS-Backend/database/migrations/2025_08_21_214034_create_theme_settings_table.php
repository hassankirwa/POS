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
        Schema::create('theme_settings', function (Blueprint $table) {
            $table->id();
            
            // Theme Configuration
            $table->string('theme_name', 50)->default('default');
            $table->enum('theme_mode', ['light', 'dark', 'auto'])->default('light');
            $table->string('primary_color', 7)->default('#007bff'); // Hex color
            $table->string('secondary_color', 7)->default('#6c757d');
            $table->string('success_color', 7)->default('#28a745');
            $table->string('warning_color', 7)->default('#ffc107');
            $table->string('danger_color', 7)->default('#dc3545');
            $table->string('info_color', 7)->default('#17a2b8');
            
            // Background Settings
            $table->string('background_color', 7)->default('#ffffff');
            $table->string('sidebar_color', 7)->default('#f8f9fa');
            $table->string('navbar_color', 7)->default('#ffffff');
            $table->string('card_background', 7)->default('#ffffff');
            
            // Text and Font Settings
            $table->string('text_color', 7)->default('#212529');
            $table->string('text_muted_color', 7)->default('#6c757d');
            $table->string('font_family', 100)->default('Inter, system-ui, sans-serif');
            $table->enum('font_size', ['small', 'medium', 'large'])->default('medium');
            $table->enum('font_weight', ['light', 'normal', 'medium', 'bold'])->default('normal');
            
            // Layout Settings
            $table->enum('sidebar_position', ['left', 'right'])->default('left');
            $table->boolean('sidebar_collapsed')->default(false);
            $table->boolean('show_breadcrumbs')->default(true);
            $table->boolean('show_page_header')->default(true);
            $table->enum('layout_type', ['fluid', 'boxed'])->default('fluid');
            $table->integer('container_width')->default(1200); // in pixels
            
            // Border and Spacing
            $table->string('border_radius', 10)->default('0.375rem');
            $table->string('border_color', 7)->default('#dee2e6');
            $table->enum('spacing', ['compact', 'normal', 'relaxed'])->default('normal');
            
            // Button Settings
            $table->enum('button_style', ['square', 'rounded', 'pill'])->default('rounded');
            $table->enum('button_size', ['small', 'medium', 'large'])->default('medium');
            
            // Table Settings
            $table->boolean('table_striped')->default(true);
            $table->boolean('table_hover')->default(true);
            $table->string('table_border_color', 7)->default('#dee2e6');
            
            // Animation Settings
            $table->boolean('enable_animations')->default(true);
            $table->enum('animation_speed', ['slow', 'normal', 'fast'])->default('normal');
            $table->boolean('enable_transitions')->default(true);
            
            // Notification Settings
            $table->enum('notification_position', ['top-right', 'top-left', 'bottom-right', 'bottom-left'])->default('top-right');
            $table->integer('notification_duration')->default(5000); // in milliseconds
            
            // Custom CSS
            $table->text('custom_css')->nullable();
            $table->text('custom_js')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theme_settings');
    }
};
