<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Appetizers',
                'description' => 'Starters and small plates',
                'color' => '#f59e0b',
                'icon' => 'cookie',
                'sort_order' => 1,
            ],
            [
                'name' => 'Main Courses',
                'description' => 'Main dishes and entrees',
                'color' => '#ef4444',
                'icon' => 'utensils',
                'sort_order' => 2,
            ],
            [
                'name' => 'Grilled Items',
                'description' => 'Grilled meats and vegetables',
                'color' => '#dc2626',
                'icon' => 'fire',
                'sort_order' => 3,
            ],
            [
                'name' => 'Pasta & Rice',
                'description' => 'Pasta dishes and rice meals',
                'color' => '#fbbf24',
                'icon' => 'bowl-rice',
                'sort_order' => 4,
            ],
            [
                'name' => 'Seafood',
                'description' => 'Fresh fish and seafood dishes',
                'color' => '#06b6d4',
                'icon' => 'fish',
                'sort_order' => 5,
            ],
            [
                'name' => 'Vegetarian',
                'description' => 'Plant-based dishes and salads',
                'color' => '#22c55e',
                'icon' => 'leaf',
                'sort_order' => 6,
            ],
            [
                'name' => 'Desserts',
                'description' => 'Sweet treats and desserts',
                'color' => '#ec4899',
                'icon' => 'cake',
                'sort_order' => 7,
            ],
            [
                'name' => 'Hot Beverages',
                'description' => 'Coffee, tea, and hot drinks',
                'color' => '#92400e',
                'icon' => 'coffee',
                'sort_order' => 8,
            ],
            [
                'name' => 'Cold Beverages',
                'description' => 'Juices, sodas, and cold drinks',
                'color' => '#3b82f6',
                'icon' => 'glass-water',
                'sort_order' => 9,
            ],
            [
                'name' => 'Alcoholic Beverages',
                'description' => 'Beer, wine, and cocktails',
                'color' => '#7c3aed',
                'icon' => 'wine',
                'sort_order' => 10,
            ],
            [
                'name' => 'Kids Menu',
                'description' => 'Child-friendly meals',
                'color' => '#f97316',
                'icon' => 'star',
                'sort_order' => 11,
            ],
            [
                'name' => 'Breakfast',
                'description' => 'Morning meals and breakfast items',
                'color' => '#facc15',
                'icon' => 'sun',
                'sort_order' => 12,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
