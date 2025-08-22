<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories
        $appetizers = Category::where('name', 'Appetizers')->first();
        $mainCourses = Category::where('name', 'Main Courses')->first();
        $grilled = Category::where('name', 'Grilled Items')->first();
        $pastaRice = Category::where('name', 'Pasta & Rice')->first();
        $seafood = Category::where('name', 'Seafood')->first();
        $vegetarian = Category::where('name', 'Vegetarian')->first();
        $desserts = Category::where('name', 'Desserts')->first();
        $hotBeverages = Category::where('name', 'Hot Beverages')->first();
        $coldBeverages = Category::where('name', 'Cold Beverages')->first();
        $alcoholic = Category::where('name', 'Alcoholic Beverages')->first();
        $kidsMenu = Category::where('name', 'Kids Menu')->first();
        $breakfast = Category::where('name', 'Breakfast')->first();

        $products = [
            // Appetizers
            [
                'name' => 'Chicken Wings (6pcs)',
                'description' => 'Crispy chicken wings with choice of sauce',
                'category_id' => $appetizers->id,
                'price' => 850.00,
                'cost_price' => 400.00,
                'stock_quantity' => 50,
                'unit' => 'portion',
                'tags' => 'chicken,wings,spicy,crispy',
            ],
            [
                'name' => 'Mozzarella Sticks',
                'description' => 'Fried mozzarella cheese sticks with marinara sauce',
                'category_id' => $appetizers->id,
                'price' => 650.00,
                'cost_price' => 300.00,
                'stock_quantity' => 30,
                'unit' => 'portion',
                'tags' => 'cheese,fried,vegetarian',
            ],
            [
                'name' => 'Samosas (3pcs)',
                'description' => 'Traditional pastry filled with spiced vegetables',
                'category_id' => $appetizers->id,
                'price' => 300.00,
                'cost_price' => 150.00,
                'stock_quantity' => 40,
                'unit' => 'portion',
                'tags' => 'pastry,vegetarian,traditional',
            ],

            // Main Courses
            [
                'name' => 'Beef Stew with Ugali',
                'description' => 'Traditional Kenyan beef stew served with ugali',
                'category_id' => $mainCourses->id,
                'price' => 1200.00,
                'cost_price' => 600.00,
                'stock_quantity' => 25,
                'unit' => 'portion',
                'tags' => 'beef,traditional,ugali,kenyan',
            ],
            [
                'name' => 'Chicken Tikka Masala',
                'description' => 'Tender chicken in creamy tomato curry sauce',
                'category_id' => $mainCourses->id,
                'price' => 1400.00,
                'cost_price' => 700.00,
                'stock_quantity' => 20,
                'unit' => 'portion',
                'tags' => 'chicken,curry,indian,creamy',
            ],
            [
                'name' => 'Beef Stroganoff',
                'description' => 'Tender beef strips in rich mushroom sauce',
                'category_id' => $mainCourses->id,
                'price' => 1600.00,
                'cost_price' => 800.00,
                'stock_quantity' => 15,
                'unit' => 'portion',
                'tags' => 'beef,mushroom,european',
            ],

            // Grilled Items
            [
                'name' => 'Grilled Chicken Breast',
                'description' => 'Marinated chicken breast grilled to perfection',
                'category_id' => $grilled->id,
                'price' => 1300.00,
                'cost_price' => 650.00,
                'stock_quantity' => 30,
                'unit' => 'portion',
                'tags' => 'chicken,grilled,healthy,protein',
            ],
            [
                'name' => 'BBQ Ribs',
                'description' => 'Slow-cooked pork ribs with BBQ sauce',
                'category_id' => $grilled->id,
                'price' => 1800.00,
                'cost_price' => 900.00,
                'stock_quantity' => 12,
                'unit' => 'portion',
                'tags' => 'pork,ribs,bbq,grilled',
            ],
            [
                'name' => 'Grilled Fish Fillet',
                'description' => 'Fresh fish fillet grilled with herbs',
                'category_id' => $grilled->id,
                'price' => 1500.00,
                'cost_price' => 750.00,
                'stock_quantity' => 18,
                'unit' => 'portion',
                'tags' => 'fish,grilled,healthy,herbs',
            ],

            // Pasta & Rice
            [
                'name' => 'Chicken Biryani',
                'description' => 'Aromatic basmati rice with spiced chicken',
                'category_id' => $pastaRice->id,
                'price' => 1100.00,
                'cost_price' => 550.00,
                'stock_quantity' => 25,
                'unit' => 'portion',
                'tags' => 'chicken,rice,biryani,spiced',
            ],
            [
                'name' => 'Spaghetti Bolognese',
                'description' => 'Classic pasta with meat sauce',
                'category_id' => $pastaRice->id,
                'price' => 950.00,
                'cost_price' => 450.00,
                'stock_quantity' => 30,
                'unit' => 'portion',
                'tags' => 'pasta,beef,italian,tomato',
            ],
            [
                'name' => 'Chicken Fried Rice',
                'description' => 'Wok-fried rice with chicken and vegetables',
                'category_id' => $pastaRice->id,
                'price' => 800.00,
                'cost_price' => 400.00,
                'stock_quantity' => 35,
                'unit' => 'portion',
                'tags' => 'rice,chicken,vegetables,asian',
            ],

            // Seafood
            [
                'name' => 'Grilled Salmon',
                'description' => 'Atlantic salmon grilled with lemon butter',
                'category_id' => $seafood->id,
                'price' => 2200.00,
                'cost_price' => 1100.00,
                'stock_quantity' => 10,
                'unit' => 'portion',
                'tags' => 'salmon,grilled,premium,healthy',
            ],
            [
                'name' => 'Fish & Chips',
                'description' => 'Battered fish with golden fries',
                'category_id' => $seafood->id,
                'price' => 1200.00,
                'cost_price' => 600.00,
                'stock_quantity' => 20,
                'unit' => 'portion',
                'tags' => 'fish,chips,battered,classic',
            ],
            [
                'name' => 'Prawn Curry',
                'description' => 'Coconut curry with fresh prawns',
                'category_id' => $seafood->id,
                'price' => 1800.00,
                'cost_price' => 900.00,
                'stock_quantity' => 15,
                'unit' => 'portion',
                'tags' => 'prawns,curry,coconut,spicy',
            ],

            // Vegetarian
            [
                'name' => 'Vegetable Curry',
                'description' => 'Mixed vegetables in aromatic curry sauce',
                'category_id' => $vegetarian->id,
                'price' => 750.00,
                'cost_price' => 350.00,
                'stock_quantity' => 40,
                'unit' => 'portion',
                'tags' => 'vegetables,curry,vegan,healthy',
            ],
            [
                'name' => 'Greek Salad',
                'description' => 'Fresh salad with feta cheese and olives',
                'category_id' => $vegetarian->id,
                'price' => 650.00,
                'cost_price' => 300.00,
                'stock_quantity' => 30,
                'unit' => 'portion',
                'tags' => 'salad,feta,olives,healthy',
            ],
            [
                'name' => 'Margherita Pizza',
                'description' => 'Classic pizza with tomato, mozzarella, and basil',
                'category_id' => $vegetarian->id,
                'price' => 1000.00,
                'cost_price' => 500.00,
                'stock_quantity' => 20,
                'unit' => 'portion',
                'tags' => 'pizza,cheese,tomato,italian',
            ],

            // Desserts
            [
                'name' => 'Chocolate Cake Slice',
                'description' => 'Rich chocolate cake with chocolate frosting',
                'category_id' => $desserts->id,
                'price' => 450.00,
                'cost_price' => 200.00,
                'stock_quantity' => 25,
                'unit' => 'slice',
                'tags' => 'chocolate,cake,sweet,dessert',
            ],
            [
                'name' => 'Tiramisu',
                'description' => 'Italian coffee-flavored dessert',
                'category_id' => $desserts->id,
                'price' => 550.00,
                'cost_price' => 250.00,
                'stock_quantity' => 15,
                'unit' => 'portion',
                'tags' => 'coffee,italian,cream,dessert',
            ],
            [
                'name' => 'Ice Cream Sundae',
                'description' => 'Vanilla ice cream with chocolate sauce and nuts',
                'category_id' => $desserts->id,
                'price' => 350.00,
                'cost_price' => 150.00,
                'stock_quantity' => 30,
                'unit' => 'portion',
                'tags' => 'ice cream,chocolate,nuts,cold',
            ],

            // Hot Beverages
            [
                'name' => 'Cappuccino',
                'description' => 'Espresso with steamed milk foam',
                'category_id' => $hotBeverages->id,
                'price' => 250.00,
                'cost_price' => 80.00,
                'stock_quantity' => 100,
                'unit' => 'cup',
                'tags' => 'coffee,espresso,milk,hot',
            ],
            [
                'name' => 'Masala Chai',
                'description' => 'Spiced tea with milk and herbs',
                'category_id' => $hotBeverages->id,
                'price' => 150.00,
                'cost_price' => 50.00,
                'stock_quantity' => 100,
                'unit' => 'cup',
                'tags' => 'tea,spiced,milk,traditional',
            ],
            [
                'name' => 'Hot Chocolate',
                'description' => 'Rich chocolate drink with whipped cream',
                'category_id' => $hotBeverages->id,
                'price' => 200.00,
                'cost_price' => 70.00,
                'stock_quantity' => 80,
                'unit' => 'cup',
                'tags' => 'chocolate,cream,sweet,hot',
            ],

            // Cold Beverages
            [
                'name' => 'Fresh Orange Juice',
                'description' => 'Freshly squeezed orange juice',
                'category_id' => $coldBeverages->id,
                'price' => 200.00,
                'cost_price' => 80.00,
                'stock_quantity' => 50,
                'unit' => 'glass',
                'tags' => 'orange,fresh,juice,vitamin c',
            ],
            [
                'name' => 'Coca Cola',
                'description' => 'Classic cola soft drink',
                'category_id' => $coldBeverages->id,
                'price' => 120.00,
                'cost_price' => 50.00,
                'stock_quantity' => 100,
                'unit' => 'bottle',
                'tags' => 'cola,soft drink,fizzy',
            ],
            [
                'name' => 'Iced Tea',
                'description' => 'Refreshing iced tea with lemon',
                'category_id' => $coldBeverages->id,
                'price' => 150.00,
                'cost_price' => 60.00,
                'stock_quantity' => 60,
                'unit' => 'glass',
                'tags' => 'tea,iced,lemon,refreshing',
            ],

            // Alcoholic Beverages
            [
                'name' => 'Tusker Beer',
                'description' => 'Kenyan premium lager beer',
                'category_id' => $alcoholic->id,
                'price' => 300.00,
                'cost_price' => 150.00,
                'stock_quantity' => 50,
                'unit' => 'bottle',
                'tags' => 'beer,lager,kenyan,alcohol',
            ],
            [
                'name' => 'House Red Wine',
                'description' => 'Table red wine by the glass',
                'category_id' => $alcoholic->id,
                'price' => 400.00,
                'cost_price' => 200.00,
                'stock_quantity' => 30,
                'unit' => 'glass',
                'tags' => 'wine,red,alcohol,grape',
            ],

            // Kids Menu
            [
                'name' => 'Chicken Nuggets & Chips',
                'description' => 'Crispy chicken nuggets with fries',
                'category_id' => $kidsMenu->id,
                'price' => 600.00,
                'cost_price' => 300.00,
                'stock_quantity' => 40,
                'unit' => 'portion',
                'tags' => 'chicken,nuggets,kids,chips',
            ],
            [
                'name' => 'Mini Pizza',
                'description' => 'Small cheese pizza for kids',
                'category_id' => $kidsMenu->id,
                'price' => 500.00,
                'cost_price' => 250.00,
                'stock_quantity' => 30,
                'unit' => 'portion',
                'tags' => 'pizza,cheese,kids,small',
            ],

            // Breakfast
            [
                'name' => 'Full English Breakfast',
                'description' => 'Eggs, bacon, sausage, beans, toast',
                'category_id' => $breakfast->id,
                'price' => 800.00,
                'cost_price' => 400.00,
                'stock_quantity' => 30,
                'unit' => 'portion',
                'tags' => 'eggs,bacon,sausage,breakfast',
            ],
            [
                'name' => 'Pancakes with Syrup',
                'description' => 'Fluffy pancakes with maple syrup',
                'category_id' => $breakfast->id,
                'price' => 450.00,
                'cost_price' => 200.00,
                'stock_quantity' => 40,
                'unit' => 'portion',
                'tags' => 'pancakes,syrup,sweet,breakfast',
            ],
            [
                'name' => 'Mandazi (4pcs)',
                'description' => 'Traditional Kenyan donuts',
                'category_id' => $breakfast->id,
                'price' => 200.00,
                'cost_price' => 80.00,
                'stock_quantity' => 60,
                'unit' => 'portion',
                'tags' => 'mandazi,donuts,traditional,kenyan',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
