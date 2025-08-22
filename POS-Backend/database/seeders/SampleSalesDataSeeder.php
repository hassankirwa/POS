<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PaymentTransaction;
use App\Models\AdminUser;
use Carbon\Carbon;

class SampleSalesDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get available products
        $products = Product::where('is_active', true)->get();
        
        if ($products->isEmpty()) {
            $this->command->info('No products found. Please run ProductSeeder first.');
            return;
        }

        // Get first admin user
        $adminUser = AdminUser::first();
        if (!$adminUser) {
            $this->command->info('No admin user found. Please create an admin user first.');
            return;
        }

        $paymentMethods = ['cash', 'card', 'mpesa'];
        
        // Generate sales data for the last 30 days
        for ($i = 0; $i < 30; $i++) {
            $date = Carbon::now()->subDays($i);
            
            // Generate 5-15 orders per day
            $ordersCount = rand(5, 15);
            
            for ($j = 0; $j < $ordersCount; $j++) {
                // Random hour between 9 AM and 9 PM
                $hour = rand(9, 21);
                $minute = rand(0, 59);
                $orderDate = $date->copy()->setTime($hour, $minute);
                
                // Create order
                $order = Order::create([
                    'order_number' => 'ORD-' . $orderDate->format('Ymd') . '-' . str_pad($j + 1, 3, '0', STR_PAD_LEFT),
                    'admin_user_id' => $adminUser->id,
                    'customer_name' => 'Customer ' . ($j + 1),
                    'order_type' => 'pos',
                    'status' => 'completed',
                    'payment_status' => 'paid',
                    'subtotal' => 0,
                    'tax_amount' => 0,
                    'discount_amount' => 0,
                    'total_amount' => 0,
                    'completed_at' => $orderDate,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
                
                // Add 1-4 items per order
                $itemsCount = rand(1, 4);
                $orderTotal = 0;
                
                for ($k = 0; $k < $itemsCount; $k++) {
                    $product = $products->random();
                    $quantity = rand(1, 3);
                    $lineTotal = $product->price * $quantity;
                    $orderTotal += $lineTotal;
                    
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'quantity' => $quantity,
                        'unit_price' => $product->price,
                        'cost_price' => $product->cost_price,
                        'line_total' => $lineTotal,
                        'created_at' => $orderDate,
                        'updated_at' => $orderDate,
                    ]);
                }
                
                // Update order totals
                $taxAmount = $orderTotal * 0.16; // 16% VAT
                $totalAmount = $orderTotal + $taxAmount;
                
                $order->update([
                    'subtotal' => $orderTotal,
                    'tax_amount' => $taxAmount,
                    'total_amount' => $totalAmount,
                    'paid_amount' => $totalAmount,
                ]);
                
                // Create payment transaction
                $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
                PaymentTransaction::create([
                    'order_id' => $order->id,
                    'transaction_id' => 'TXN-' . $orderDate->format('YmdHis') . '-' . $order->id,
                    'payment_method' => $paymentMethod,
                    'status' => 'completed',
                    'amount' => $totalAmount,
                    'currency' => 'KES',
                    'processed_at' => $orderDate,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }
        }
        
        $this->command->info('Sample sales data created for the last 30 days.');
    }
} 