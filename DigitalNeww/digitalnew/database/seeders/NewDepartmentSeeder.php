<?php

namespace Database\Seeders;

use App\Models\NewDepartment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewDepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Engineering',
                'description' => 'Technical and engineering projects department',
                'is_active' => true
            ],
            [
                'name' => 'HR',
                'description' => 'Human Resources department',
                'is_active' => true
            ],
            [
                'name' => 'Finance',
                'description' => 'Financial operations and accounting',
                'is_active' => true
            ],
            [
                'name' => 'Operations',
                'description' => 'General operations and administration',
                'is_active' => true
            ],
            [
                'name' => 'Sales',
                'description' => 'Sales and business development',
                'is_active' => true
            ],
            [
                'name' => 'Marketing',
                'description' => 'Marketing and promotional activities',
                'is_active' => true
            ]
        ];

        foreach ($departments as $departmentData) {
            NewDepartment::firstOrCreate(
                ['name' => $departmentData['name']],
                $departmentData
            );
        }
    }
}
