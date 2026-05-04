<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\NewDepartment;

class LocationDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample locations
        $locations = [
            [
                'name' => 'Mumbai Office',
                'address' => '123 Business District, Mumbai, Maharashtra',
                'phone' => '+91-22-12345678',
                'email' => 'mumbai@digitalnew.com',
                'is_active' => true,
            ],
            [
                'name' => 'Delhi Office',
                'address' => '456 Corporate Plaza, New Delhi',
                'phone' => '+91-11-87654321',
                'email' => 'delhi@digitalnew.com',
                'is_active' => true,
            ],
            [
                'name' => 'Bangalore Office',
                'address' => '789 Tech Park, Bangalore, Karnataka',
                'phone' => '+91-80-11223344',
                'email' => 'bangalore@digitalnew.com',
                'is_active' => true,
            ],
            [
                'name' => 'Chennai Office',
                'address' => '321 IT Corridor, Chennai, Tamil Nadu',
                'phone' => '+91-44-55667788',
                'email' => 'chennai@digitalnew.com',
                'is_active' => true,
            ],
        ];

        foreach ($locations as $locationData) {
            Location::firstOrCreate(
                ['name' => $locationData['name']],
                $locationData
            );
        }

        // Create sample departments
        $departments = [
            [
                'name' => 'Human Resources',
                'description' => 'HR Department for employee management',
                'is_active' => true,
            ],
            [
                'name' => 'Information Technology',
                'description' => 'IT Department for technical support',
                'is_active' => true,
            ],
            [
                'name' => 'Finance & Accounting',
                'description' => 'Finance Department for financial management',
                'is_active' => true,
            ],
            [
                'name' => 'Sales & Marketing',
                'description' => 'Sales Department for business development',
                'is_active' => true,
            ],
            [
                'name' => 'Operations',
                'description' => 'Operations Department for day-to-day operations',
                'is_active' => true,
            ],
            [
                'name' => 'Engineering',
                'description' => 'Engineering Department for technical projects',
                'is_active' => true,
            ],
            [
                'name' => 'Customer Support',
                'description' => 'Customer Support Department',
                'is_active' => true,
            ],
            [
                'name' => 'Quality Assurance',
                'description' => 'QA Department for quality control',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $departmentData) {
            NewDepartment::firstOrCreate(
                ['name' => $departmentData['name']],
                $departmentData
            );
        }

        echo "✓ Locations and Departments seeded successfully!\n";
        echo "Locations: " . Location::count() . " created\n";
        echo "Departments: " . NewDepartment::count() . " created\n";
    }
}
