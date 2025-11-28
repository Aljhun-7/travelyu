<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;
use App\Models\TouristSpot;

class MainPackageSeeder extends Seeder
{
    public function run(): void
    {
        $spots = TouristSpot::pluck('id')->toArray();
        shuffle($spots);

        $mainPackages = [
            [
                'name' => 'La Union Explorer Package',
                'description' => 'A combination of natural, cultural, and beach attractions.',
                'price' => 1999,
                'spot_ids' => array_slice($spots, 0, 5),
                'is_main' => true
            ],
            [
                'name' => 'Surf & Nature Adventure',
                'description' => 'Best attractions for a thrilling nature and surf trip.',
                'price' => 2499,
                'spot_ids' => array_slice($spots, 5, 5),
                'is_main' => true
            ],
            [
                'name' => 'Cultural Heritage Journey',
                'description' => 'Explore the historical and cultural highlights of La Union.',
                'price' => 1799,
                'spot_ids' => array_slice($spots, 10, 5),
                'is_main' => true
            ],
        ];

        foreach ($mainPackages as $package) {
            Package::create($package);
        }
    }
}
