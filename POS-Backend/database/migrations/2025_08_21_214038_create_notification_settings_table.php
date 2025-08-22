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
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->id();
            
            // Email Notification Settings
            $table->boolean('email_notifications_enabled')->default(true);
            $table->json('notification_emails')->nullable(); // Array of email addresses
            
            // Low Stock Alerts
            $table->boolean('low_stock_alerts')->default(true);
            $table->boolean('low_stock_email')->default(true);
            $table->boolean('low_stock_dashboard')->default(true);
            $table->integer('low_stock_threshold_override')->nullable(); // Override global setting
            
            // Sales Notifications
            $table->boolean('daily_sales_report')->default(true);
            $table->string('daily_report_time', 5)->default('18:00'); // HH:MM format
            $table->boolean('weekly_sales_report')->default(true);
            $table->enum('weekly_report_day', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])->default('monday');
            $table->boolean('monthly_sales_report')->default(true);
            $table->integer('monthly_report_day')->default(1); // Day of month
            
            // Order Notifications
            $table->boolean('new_order_notification')->default(false);
            $table->boolean('order_refund_notification')->default(true);
            $table->boolean('failed_payment_notification')->default(true);
            
            // System Alerts
            $table->boolean('system_backup_alerts')->default(true);
            $table->boolean('system_error_alerts')->default(true);
            $table->boolean('security_alerts')->default(true);
            $table->boolean('login_failure_alerts')->default(true);
            $table->integer('max_login_attempts')->default(5);
            
            // Performance Monitoring
            $table->boolean('performance_alerts')->default(false);
            $table->integer('slow_query_threshold')->default(1000); // milliseconds
            $table->integer('memory_usage_threshold')->default(80); // percentage
            
            // Customer Notifications
            $table->boolean('send_receipt_email')->default(false);
            $table->boolean('send_receipt_sms')->default(false);
            $table->text('receipt_email_template')->nullable();
            $table->text('receipt_sms_template')->nullable();
            
            // Promotional Notifications
            $table->boolean('promotional_emails')->default(false);
            $table->boolean('promotional_sms')->default(false);
            $table->text('promotional_email_template')->nullable();
            $table->text('promotional_sms_template')->nullable();
            
            // Notification Channels
            $table->boolean('email_channel')->default(true);
            $table->boolean('sms_channel')->default(false);
            $table->boolean('slack_channel')->default(false);
            $table->boolean('webhook_channel')->default(false);
            
            // Channel Configuration
            $table->string('slack_webhook_url')->nullable();
            $table->string('webhook_url')->nullable();
            $table->string('sms_provider', 50)->nullable(); // twilio, africastalking, etc.
            $table->json('sms_config')->nullable(); // Provider-specific config
            
            // Notification Timing
            $table->string('notification_start_time', 5)->default('08:00');
            $table->string('notification_end_time', 5)->default('20:00');
            $table->json('notification_days')->nullable(); // Days of week to send notifications
            $table->string('timezone', 50)->default('Africa/Nairobi');
            
            // Frequency Controls
            $table->integer('max_emails_per_hour')->default(10);
            $table->integer('max_sms_per_hour')->default(5);
            $table->boolean('batch_notifications')->default(true);
            $table->integer('batch_size')->default(50);
            $table->integer('batch_delay_minutes')->default(5);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
};
