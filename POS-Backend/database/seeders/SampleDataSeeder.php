<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create categories
        $food = Category::firstOrCreate([
            'name' => 'Food'
        ], [
            'description' => 'Food items and meals',
            'color' => '#10B981',
            'is_active' => true
        ]);

        $drinks = Category::firstOrCreate([
            'name' => 'Drinks'
        ], [
            'description' => 'Beverages and drinks',
            'color' => '#3B82F6',
            'is_active' => true
        ]);

        $desserts = Category::firstOrCreate([
            'name' => 'Desserts'
        ], [
            'description' => 'Sweet treats and desserts',
            'color' => '#F59E0B',
            'is_active' => true
        ]);

        // Create sample products
        $products = [
            // Food items
            [
                'name' => 'Ugali with Beef Stew',
                'description' => 'Traditional Kenyan meal with tender beef stew',
                'category_id' => $food->id,
                'price' => 450.00,
                'cost_price' => 300.00,
                'stock_quantity' => 50,
                'min_stock_level' => 10,
                'sku' => 'FOOD001',
                'is_active' => true
            ],
            [
                'name' => 'Nyama Choma',
                'description' => 'Grilled meat, Kenyan style barbecue',
                'category_id' => $food->id,
                'price' => 800.00,
                'cost_price' => 500.00,
                'stock_quantity' => 30,
                'min_stock_level' => 5,
                'sku' => 'FOOD002',
                'is_active' => true
            ],
            [
                'name' => 'Pilau Rice',
                'description' => 'Spiced rice with meat',
                'category_id' => $food->id,
                'price' => 380.00,
                'cost_price' => 250.00,
                'stock_quantity' => 40,
                'min_stock_level' => 8,
                'sku' => 'FOOD003',
                'is_active' => true
            ],
            [
                'name' => 'Chapati',
                'description' => 'Soft flatbread',
                'category_id' => $food->id,
                'price' => 50.00,
                'cost_price' => 20.00,
                'stock_quantity' => 100,
                'min_stock_level' => 20,
                'sku' => 'FOOD004',
                'is_active' => true
            ],
            [
                'name' => 'Sukuma Wiki',
                'description' => 'Sautéed collard greens',
                'category_id' => $food->id,
                'price' => 120.00,
                'cost_price' => 60.00,
                'stock_quantity' => 60,
                'min_stock_level' => 15,
                'sku' => 'FOOD005',
                'is_active' => true
            ],

            // Drinks
            [
                'name' => 'Tusker Beer',
                'description' => 'Local Kenyan beer',
                'category_id' => $drinks->id,
                'price' => 250.00,
                'cost_price' => 150.00,
                'stock_quantity' => 80,
                'min_stock_level' => 20,
                'sku' => 'DRINK001',
                'is_active' => true
            ],
            [
                'name' => 'Coca Cola',
                'description' => 'Classic soft drink',
                'category_id' => $drinks->id,
                'price' => 80.00,
                'cost_price' => 50.00,
                'stock_quantity' => 120,
                'min_stock_level' => 30,
                'sku' => 'DRINK002',
                'is_active' => true
            ],
            [
                'name' => 'Chai Tea',
                'description' => 'Kenyan spiced tea',
                'category_id' => $drinks->id,
                'price' => 60.00,
                'cost_price' => 20.00,
                'stock_quantity' => 100,
                'min_stock_level' => 25,
                'sku' => 'DRINK003',
                'is_active' => true
            ],
            [
                'name' => 'Fresh Orange Juice',
                'description' => 'Freshly squeezed orange juice',
                'category_id' => $drinks->id,
                'price' => 150.00,
                'cost_price' => 80.00,
                'stock_quantity' => 50,
                'min_stock_level' => 10,
                'sku' => 'DRINK004',
                'is_active' => true
            ],
            [
                'name' => 'Bottled Water',
                'description' => 'Pure drinking water',
                'category_id' => $drinks->id,
                'price' => 50.00,
                'cost_price' => 25.00,
                'stock_quantity' => 200,
                'min_stock_level' => 50,
                'sku' => 'DRINK005',
                'is_active' => true
            ],

            // Desserts
            [
                'name' => 'Mandazi',
                'description' => 'Kenyan sweet fried bread',
                'category_id' => $desserts->id,
                'price' => 30.00,
                'cost_price' => 15.00,
                'stock_quantity' => 80,
                'min_stock_level' => 20,
                'sku' => 'DESSERT001',
                'is_active' => true
            ],
            [
                'name' => 'Ice Cream Scoop',
                'description' => 'Vanilla ice cream',
                'category_id' => $desserts->id,
                'price' => 120.00,
                'cost_price' => 60.00,
                'stock_quantity' => 40,
                'min_stock_level' => 10,
                'sku' => 'DESSERT002',
                'is_active' => true
            ],
            [
                'name' => 'Chocolate Cake Slice',
                'description' => 'Rich chocolate cake',
                'category_id' => $desserts->id,
                'price' => 200.00,
                'cost_price' => 100.00,
                'stock_quantity' => 25,
                'min_stock_level' => 5,
                'sku' => 'DESSERT003',
                'is_active' => true
            ],
            [
                'name' => 'Fruit Salad',
                'description' => 'Fresh mixed fruit salad',
                'category_id' => $desserts->id,
                'price' => 180.00,
                'cost_price' => 90.00,
                'stock_quantity' => 30,
                'min_stock_level' => 8,
                'sku' => 'DESSERT004',
                'is_active' => true
            ]
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate([
                'sku' => $productData['sku']
            ], $productData);
        }

        $this->command->info('Sample categories and products created successfully!');
    }
} 
