<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AdminUser;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        AdminUser::create([
            'username' => 'admin',
            'email' => 'admin@possystem.com',
            'password' => 'password123',
            'first_name' => 'System',
            'last_name' => 'Administrator',
            'phone' => '+254700000001',
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        // Create Admin
        AdminUser::create([
            'username' => 'manager',
            'email' => 'manager@possystem.com',
            'password' => 'password123',
            'first_name' => 'Store',
            'last_name' => 'Manager',
            'phone' => '+254700000002',
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Manager
        AdminUser::create([
            'username' => 'supervisor',
            'email' => 'supervisor@possystem.com',
            'password' => 'password123',
            'first_name' => 'Floor',
            'last_name' => 'Supervisor',
            'phone' => '+254700000003',
            'role' => 'manager',
            'is_active' => true,
        ]);

        // Create Cashier
        AdminUser::create([
            'username' => 'cashier1',
            'email' => 'cashier1@possystem.com',
            'password' => 'password123',
            'first_name' => 'Mary',
            'last_name' => 'Wanjiku',
            'phone' => '+254700000004',
            'role' => 'cashier',
            'is_active' => true,
        ]);

        // Create Another Cashier
        AdminUser::create([
            'username' => 'cashier2',
            'email' => 'cashier2@possystem.com',
            'password' => 'password123',
            'first_name' => 'John',
            'last_name' => 'Kamau',
            'phone' => '+254700000005',
            'role' => 'cashier',
            'is_active' => true,
        ]);
    }
}
