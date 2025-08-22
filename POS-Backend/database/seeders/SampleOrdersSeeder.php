<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\PaymentTransaction;
use Carbon\Carbon;

class SampleOrdersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::where('is_active', true)->take(10)->get();
        
        if ($products->count() === 0) {
            $this->command->error('No products found. Please run SampleDataSeeder first.');
            return;
        }

        $paymentMethods = ['cash', 'card', 'mpesa'];
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // Create orders for today
        $this->createOrdersForDate($today, $products, $paymentMethods, 8);
        
        // Create orders for yesterday
        $this->createOrdersForDate($yesterday, $products, $paymentMethods, 6);

        // Create orders for the past week
        for ($i = 2; $i <= 7; $i++) {
            $date = Carbon::today()->subDays($i);
            $this->createOrdersForDate($date, $products, $paymentMethods, rand(3, 8));
        }

        $this->command->info('Sample orders and payments created successfully!');
    }

    private function createOrdersForDate($date, $products, $paymentMethods, $orderCount)
    {
        for ($i = 0; $i < $orderCount; $i++) {
            // Create random order time throughout the day
            $orderTime = $date->copy()->addHours(rand(8, 22))->addMinutes(rand(0, 59));
            
            // Select random products for the order
            $orderProducts = $products->random(rand(1, 4));
            $paymentMethod = $paymentMethods[array_rand($paymentMethods)];
            
            $subtotal = 0;
            $orderItems = [];
            
            foreach ($orderProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = floatval($product->price);
                $lineTotal = $quantity * $unitPrice;
                $subtotal += $lineTotal;
                
                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku ?? 'SKU-' . $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                    'cost_price' => $unitPrice * 0.6 // Assume 40% margin
                ];
            }
            
            $taxAmount = $subtotal * 0.1; // 10% tax
            $discountAmount = rand(0, 1) ? rand(0, $subtotal * 0.1) : 0; // Random discount
            $totalAmount = $subtotal + $taxAmount - $discountAmount;
            
            // Create the order
            $order = Order::create([
                'order_number' => 'ORD-' . $orderTime->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'admin_user_id' => 1, // Assuming admin user ID 1 exists
                'customer_name' => $this->generateCustomerName(),
                'customer_phone' => '+254' . rand(700000000, 799999999),
                'status' => 'completed',
                'payment_status' => 'paid',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'paid_amount' => $totalAmount,
                'completed_at' => $orderTime,
                'created_at' => $orderTime,
                'updated_at' => $orderTime
            ]);
            
            // Create order items
            foreach ($orderItems as $itemData) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $itemData['product_id'],
                    'product_name' => $itemData['product_name'],
                    'product_sku' => $itemData['product_sku'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'line_total' => $itemData['line_total'],
                    'cost_price' => $itemData['cost_price'],
                    'created_at' => $orderTime,
                    'updated_at' => $orderTime
                ]);
            }
            
            // Create payment transaction
            PaymentTransaction::create([
                'order_id' => $order->id,
                'payment_method' => $paymentMethod,
                'amount' => $totalAmount,
                'status' => 'completed',
                'transaction_id' => strtoupper($paymentMethod) . '-' . $orderTime->timestamp . '-' . rand(1000, 9999),
                'processed_at' => $orderTime,
                'created_at' => $orderTime,
                'updated_at' => $orderTime
            ]);
        }
    }

    private function generateCustomerName()
    {
        $firstNames = ['John', 'Jane', 'Michael', 'Sarah', 'David', 'Mary', 'Peter', 'Grace', 'James', 'Lucy', 'Samuel', 'Faith'];
        $lastNames = ['Kamau', 'Wanjiku', 'Mwangi', 'Njeri', 'Kiprotich', 'Achieng', 'Maina', 'Wambui', 'Kiprop', 'Awuor'];
        
        return $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    }
} 