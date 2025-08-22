<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run seeders in order (due to foreign key dependencies)
        $this->call([
            AdminUserSeeder::class,        // Create admin users first
            CategorySeeder::class,         // Create categories before products
            ProductSeeder::class,          // Create products after categories
            BusinessSettingSeeder::class,  // Create system settings
        ]);

        $this->command->info('Restaurant POS database seeded successfully!');
        $this->command->info('Default login credentials:');
        $this->command->info('Super Admin - Username: admin, Password: password123');
        $this->command->info('Manager - Username: manager, Password: password123');
        $this->command->info('Cashier - Username: cashier1, Password: password123');
    }
}
