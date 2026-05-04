<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Mumbai',
                'description' => 'Mumbai office location'
            ],
            [
                'name' => 'Pune',
                'description' => 'Pune office location'
            ],
            [
                'name' => 'Delhi',
                'description' => 'Delhi office location'
            ],
            [
                'name' => 'Bangalore',
                'description' => 'Bangalore office location'
            ],
            [
                'name' => 'Chennai',
                'description' => 'Chennai office location'
            ]
        ];

        foreach ($locations as $locationData) {
            Location::firstOrCreate(
                ['name' => $locationData['name']],
                $locationData
            );
        }
    }
}
