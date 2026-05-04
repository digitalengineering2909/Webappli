<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@digitalnew.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
                'approval_status' => 'approved',
                'is_active' => true,
                'activated_at' => now(),
            ]
        );

        // Get admin role
        $adminRole = Role::where('name', 'admin')->first();
        
        if ($adminRole && !$adminUser->hasRole('admin')) {
            $adminUser->assignRole($adminRole);
            echo "Admin user created/updated: admin@digitalnew.com / admin123\n";
        }

        // Create another admin user
        $adminUser2 = User::firstOrCreate(
            ['email' => 'superadmin@digitalnew.com'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('superadmin123'),
                'email_verified_at' => now(),
                'approval_status' => 'approved',
                'is_active' => true,
                'activated_at' => now(),
            ]
        );

        if ($adminRole && !$adminUser2->hasRole('admin')) {
            $adminUser2->assignRole($adminRole);
            echo "Super admin user created/updated: superadmin@digitalnew.com / superadmin123\n";
        }

        echo "\n=== Admin Login Credentials ===\n";
        echo "Admin: admin@digitalnew.com / admin123\n";
        echo "Super Admin: superadmin@digitalnew.com / superadmin123\n";
    }
}