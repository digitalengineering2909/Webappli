<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // Dashboard permissions
            ['name' => 'view_dashboard', 'display_name' => 'View Dashboard', 'description' => 'Can view the main dashboard'],
            
            // Business permissions
            ['name' => 'manage_projects', 'display_name' => 'Manage Projects', 'description' => 'Can create, edit, and delete projects'],
            ['name' => 'view_projects', 'display_name' => 'View Projects', 'description' => 'Can view projects'],
            
            // Quotation permissions
            ['name' => 'create_quotations', 'display_name' => 'Create Quotations', 'description' => 'Can create new quotations'],
            ['name' => 'edit_quotations', 'display_name' => 'Edit Quotations', 'description' => 'Can edit quotations'],
            ['name' => 'view_quotations', 'display_name' => 'View Quotations', 'description' => 'Can view quotations'],
            ['name' => 'delete_quotations', 'display_name' => 'Delete Quotations', 'description' => 'Can delete quotations'],
            ['name' => 'authorize_quotations', 'display_name' => 'Authorize Quotations', 'description' => 'Can authorize quotations'],
            
            // Invoice permissions
            ['name' => 'create_invoices', 'display_name' => 'Create Invoices', 'description' => 'Can create new invoices'],
            ['name' => 'edit_invoices', 'display_name' => 'Edit Invoices', 'description' => 'Can edit invoices'],
            ['name' => 'view_invoices', 'display_name' => 'View Invoices', 'description' => 'Can view invoices'],
            ['name' => 'delete_invoices', 'display_name' => 'Delete Invoices', 'description' => 'Can delete invoices'],
            
            // Purchase permissions
            ['name' => 'manage_purchases', 'display_name' => 'Manage Purchases', 'description' => 'Can manage purchase operations'],
            ['name' => 'view_purchases', 'display_name' => 'View Purchases', 'description' => 'Can view purchase records'],
            
            // GST permissions
            ['name' => 'manage_gst', 'display_name' => 'Manage GST', 'description' => 'Can manage GST operations'],
            ['name' => 'view_gst', 'display_name' => 'View GST', 'description' => 'Can view GST records'],
            
            // Company permissions
            ['name' => 'manage_companies', 'display_name' => 'Manage Companies', 'description' => 'Can manage company information'],
            ['name' => 'view_companies', 'display_name' => 'View Companies', 'description' => 'Can view company information'],
            
            // User management permissions
            ['name' => 'manage_users', 'display_name' => 'Manage Users', 'description' => 'Can create, edit, and delete users'],
            ['name' => 'manage_roles', 'display_name' => 'Manage Roles', 'description' => 'Can manage user roles and permissions'],
            ['name' => 'view_users', 'display_name' => 'View Users', 'description' => 'Can view user information'],
            
            // Reports permissions
            ['name' => 'view_reports', 'display_name' => 'View Reports', 'description' => 'Can view business reports'],
            ['name' => 'export_reports', 'display_name' => 'Export Reports', 'description' => 'Can export reports'],
            
            // Settings permissions
            ['name' => 'manage_settings', 'display_name' => 'Manage Settings', 'description' => 'Can manage system settings'],
            ['name' => 'view_settings', 'display_name' => 'View Settings', 'description' => 'Can view system settings'],
            
            // Location and hierarchy permissions
            ['name' => 'manage_locations', 'display_name' => 'Manage Locations', 'description' => 'Can manage locations'],
            ['name' => 'view_locations', 'display_name' => 'View Locations', 'description' => 'Can view locations'],
            ['name' => 'manage_departments', 'display_name' => 'Manage Departments', 'description' => 'Can manage departments'],
            ['name' => 'view_departments', 'display_name' => 'View Departments', 'description' => 'Can view departments'],
            ['name' => 'manage_hierarchy', 'display_name' => 'Manage Hierarchy', 'description' => 'Can manage user hierarchy'],
            ['name' => 'view_hierarchy', 'display_name' => 'View Hierarchy', 'description' => 'Can view user hierarchy'],
            ['name' => 'assign_projects', 'display_name' => 'Assign Projects', 'description' => 'Can assign projects to users'],
        ];

        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate(
                ['name' => $permissionData['name']],
                $permissionData
            );
        }

        // Create roles
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Full system access',
                'permissions' => Permission::all()->pluck('name')->toArray()
            ],
            [
                'name' => 'manager',
                'display_name' => 'Manager',
                'description' => 'Business operations manager',
                'permissions' => [
                    'view_dashboard', 'manage_projects', 'view_projects',
                    'create_quotations', 'edit_quotations', 'view_quotations', 'authorize_quotations',
                    'create_invoices', 'edit_invoices', 'view_invoices',
                    'manage_purchases', 'view_purchases',
                    'manage_gst', 'view_gst',
                    'manage_companies', 'view_companies',
                    'view_users', 'view_reports', 'export_reports',
                    'view_settings'
                ]
            ],
            [
                'name' => 'employee',
                'display_name' => 'Employee',
                'description' => 'Standard employee access',
                'permissions' => [
                    'view_dashboard', 'view_projects',
                    'create_quotations', 'view_quotations',
                    'create_invoices', 'view_invoices',
                    'view_purchases', 'view_gst',
                    'view_companies', 'view_reports'
                ]
            ],
            [
                'name' => 'viewer',
                'display_name' => 'Viewer',
                'description' => 'Read-only access',
                'permissions' => [
                    'view_dashboard', 'view_projects', 'view_quotations',
                    'view_invoices', 'view_purchases', 'view_gst',
                    'view_companies', 'view_reports'
                ]
            ],
            [
                'name' => 'project_manager',
                'display_name' => 'Project Manager',
                'description' => 'Location head with full access to their location',
                'permissions' => [
                    'view_dashboard', 'manage_projects', 'view_projects', 'assign_projects',
                    'create_quotations', 'edit_quotations', 'view_quotations', 'authorize_quotations',
                    'create_invoices', 'edit_invoices', 'view_invoices',
                    'manage_purchases', 'view_purchases',
                    'manage_gst', 'view_gst',
                    'manage_companies', 'view_companies',
                    'view_users', 'view_reports', 'export_reports',
                    'view_locations', 'view_departments', 'view_hierarchy'
                ]
            ],
            [
                'name' => 'assistant_manager',
                'display_name' => 'Assistant Manager',
                'description' => 'Assistant to project manager',
                'permissions' => [
                    'view_dashboard', 'view_projects', 'assign_projects',
                    'create_quotations', 'edit_quotations', 'view_quotations',
                    'create_invoices', 'view_invoices',
                    'view_purchases', 'view_gst',
                    'view_companies', 'view_reports'
                ]
            ],
            [
                'name' => 'engineering_manager',
                'display_name' => 'Engineering Manager',
                'description' => 'Technical head for engineering projects',
                'permissions' => [
                    'view_dashboard', 'manage_projects', 'view_projects', 'assign_projects',
                    'create_quotations', 'view_quotations',
                    'view_invoices', 'view_purchases', 'view_gst',
                    'view_companies', 'view_reports'
                ]
            ],
            [
                'name' => 'hr_manager',
                'display_name' => 'HR Manager',
                'description' => 'HR head with access to all locations',
                'permissions' => [
                    'view_dashboard', 'view_projects',
                    'view_quotations', 'view_invoices', 'view_purchases', 'view_gst',
                    'view_companies', 'view_reports',
                    'view_users', 'view_locations', 'view_departments', 'view_hierarchy',
                    'manage_hierarchy'
                ]
            ]
        ];

        foreach ($roles as $roleData) {
            $role = Role::firstOrCreate(
                ['name' => $roleData['name']],
                [
                    'display_name' => $roleData['display_name'],
                    'description' => $roleData['description']
                ]
            );

            // Assign permissions to role (for non-group-managed roles, only if they don't have group_manager_id)
            if (!$role->group_manager_id) {
                $permissionIds = Permission::whereIn('name', $roleData['permissions'])->pluck('id');
                $role->syncPermissions($permissionIds->toArray());
            }
        }

        // Assign admin role to existing users
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            User::all()->each(function ($user) use ($adminRole) {
                $user->assignRole($adminRole);
            });
        }
    }
}
