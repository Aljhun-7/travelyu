<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;
use App\Models\TouristSpot;

class MiniPackageSeeder extends Seeder
{
    public function run(): void
    {
        $beaches = TouristSpot::where('type', 'beach')->pluck('id')->toArray();
        $naturals = TouristSpot::where('type', 'natural')->pluck('id')->toArray();
        $culturals = TouristSpot::where('type', 'cultural')->pluck('id')->toArray();

        shuffle($beaches);
        shuffle($naturals);
        shuffle($culturals);

        $mini = [
            ['name' => 'Mini Adventure Package', 'price' => 799],
            ['name' => 'Nature + Culture Combo', 'price' => 699],
            ['name' => 'Beach Escape Bundle', 'price' => 749],
            ['name' => 'La Union Explorer Kit', 'price' => 899],
            ['name' => 'Cultural Discovery Pack', 'price' => 599],
            ['name' => 'Mountain + Beach Duo', 'price' => 649],
            ['name' => 'Heritage & Nature Mix', 'price' => 699],
            ['name' => 'Surf & Culture Add-on', 'price' => 899],
        ];

        foreach ($mini as $i => $m) {
            Package::create([
                'name' => $m['name'],
                'description' => 'Includes 1 beach, 1 natural, and 1 cultural spot.',
                'price' => $m['price'],
                'spot_ids' => [
                    $beaches[$i % count($beaches)],
                    $naturals[$i % count($naturals)],
                    $culturals[$i % count($culturals)],
                ],
                'is_main' => false
            ]);
        }
    }
}
