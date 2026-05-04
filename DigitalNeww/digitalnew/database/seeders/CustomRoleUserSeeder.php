<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;

class CustomRoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data
        DB::table('user_roles')->truncate();
        DB::table('role_permissions')->truncate();
        DB::table('users')->where('email', '!=', 'admin@admin.com')->delete();
        DB::table('roles')->whereNotIn('name', ['admin', 'user'])->delete();

        // Create custom roles
        $roles = [
            [
                'name' => 'Administrator',
                'display_name' => 'Administrator',
                'description' => 'Full system access and control',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'HR',
                'display_name' => 'Human Resources',
                'description' => 'HR management and employee oversight',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manager',
                'display_name' => 'Manager',
                'description' => 'Department management and team oversight',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Employee',
                'display_name' => 'Employee',
                'description' => 'Basic employee access',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($roles as $roleData) {
            $role = Role::create($roleData);
            echo "Created role: {$role->name}\n";
        }

        // Create admin users for each role
        $users = [
            [
                'name' => 'Administrator User',
                'email' => 'administrator@admin.com',
                'password' => Hash::make('admin123'),
                'role_name' => 'Administrator',
            ],
            [
                'name' => 'HR Manager',
                'email' => 'hr@admin.com',
                'password' => Hash::make('hr123'),
                'role_name' => 'HR',
            ],
            [
                'name' => 'Department Manager',
                'email' => 'manager@admin.com',
                'password' => Hash::make('manager123'),
                'role_name' => 'Manager',
            ],
            [
                'name' => 'Employee User',
                'email' => 'employee@admin.com',
                'password' => Hash::make('employee123'),
                'role_name' => 'Employee',
            ],
        ];

        foreach ($users as $userData) {
            $roleName = $userData['role_name'];
            unset($userData['role_name']);
            
            $user = User::create($userData);
            
            // Assign role to user
            $role = Role::where('name', $roleName)->first();
            if ($role) {
                DB::table('user_roles')->insert([
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                echo "Created user: {$user->name} ({$user->email}) with role: {$roleName}\n";
            }
        }

        // Assign permissions to roles
        $this->assignPermissionsToRoles();

        echo "\n=== Login Credentials ===\n";
        echo "Administrator: administrator@admin.com / admin123\n";
        echo "HR Manager: hr@admin.com / hr123\n";
        echo "Department Manager: manager@admin.com / manager123\n";
        echo "Employee: employee@admin.com / employee123\n";
        echo "Original Admin: admin@admin.com / admin123\n";
    }

    private function assignPermissionsToRoles()
    {
        // Get all permissions
        $permissions = Permission::all();
        
        // Administrator gets all permissions
        $adminRole = Role::where('name', 'Administrator')->first();
        if ($adminRole && $permissions->count() > 0) {
            foreach ($permissions as $permission) {
                DB::table('role_permissions')->insertOrIgnore([
                    'role_id' => $adminRole->id,
                    'permission_id' => $permission->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            echo "Assigned all permissions to Administrator role\n";
        }

        // HR gets HR-related permissions
        $hrRole = Role::where('name', 'HR')->first();
        if ($hrRole) {
            $hrPermissions = $permissions->filter(function($permission) {
                return str_contains(strtolower($permission->name), 'hr') || 
                       str_contains(strtolower($permission->name), 'employee') ||
                       str_contains(strtolower($permission->name), 'user') ||
                       str_contains(strtolower($permission->name), 'hierarchy');
            });
            
            foreach ($hrPermissions as $permission) {
                DB::table('role_permissions')->insertOrIgnore([
                    'role_id' => $hrRole->id,
                    'permission_id' => $permission->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            echo "Assigned HR permissions to HR role\n";
        }

        // Manager gets management permissions
        $managerRole = Role::where('name', 'Manager')->first();
        if ($managerRole) {
            $managerPermissions = $permissions->filter(function($permission) {
                return str_contains(strtolower($permission->name), 'view') || 
                       str_contains(strtolower($permission->name), 'dashboard') ||
                       str_contains(strtolower($permission->name), 'project') ||
                       str_contains(strtolower($permission->name), 'report');
            });
            
            foreach ($managerPermissions as $permission) {
                DB::table('role_permissions')->insertOrIgnore([
                    'role_id' => $managerRole->id,
                    'permission_id' => $permission->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            echo "Assigned management permissions to Manager role\n";
        }

        // Employee gets basic permissions
        $employeeRole = Role::where('name', 'Employee')->first();
        if ($employeeRole) {
            $employeePermissions = $permissions->filter(function($permission) {
                return str_contains(strtolower($permission->name), 'view_dashboard') ||
                       str_contains(strtolower($permission->name), 'view_profile');
            });
            
            foreach ($employeePermissions as $permission) {
                DB::table('role_permissions')->insertOrIgnore([
                    'role_id' => $employeeRole->id,
                    'permission_id' => $permission->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            echo "Assigned basic permissions to Employee role\n";
        }
    }
}
