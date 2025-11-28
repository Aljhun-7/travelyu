<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TouristSpot;

class TouristSpotSeeder extends Seeder
{
    public function run(): void
    {
        $spots = [
            ['name' => 'Tangadan Falls', 'type' => 'natural', 'image' => 'naturepop1.jpg'],
            ['name' => 'Ma-Cho Temple', 'type' => 'cultural', 'image' => 'culturepop1.jpg'],
            ['name' => 'San Juan Chruch', 'type' => 'cultural', 'image' => 'culturepop3.jpg'],
            ['name' => 'Baluarte Watch Tower', 'type' => 'cultural', 'image' => 'culturepop4.jpg'] ,
            ['name' => 'Pebble Beach', 'type' => 'beach', 'image' => 'beachpop3.jpg'],
            ['name' => 'Man-Made Forest', 'type' => 'natural', 'image' => 'naturalpop3.jpg'],
            ['name' => 'Intake River', 'type' => 'natural', 'image' => 'naturalpop4.jpg'],
            ['name' => 'Poro Point Baywalk', 'type' => 'beach', 'image' => 'beachpop.jpg'],
            ['name' => 'Immuki Island', 'type' => 'natural', 'image' => 'naturalpop2.jpg'],
            ['name' => 'Sunset Bay Beach', 'type' => 'beach', 'image' => 'beachpop2.jpg'],
            ['name' => 'Bacsil Ridge', 'type' => 'cultural', 'image' => 'culturepop5.jpg'],
            ['name' => 'Darigayos Beach', 'type' => 'beach', 'image' => 'beachpop4.jpg'],
            ['name' => 'Pindangan Ruins', 'type' => 'cultural', 'image' => 'culturepop2.jpg'],
            ['name' => 'San Juan Beach', 'type' => 'beach', 'image' => 'beachpop5.jpg'],
            ['name' => 'Pagad Pugo Adventure', 'type' => 'natural', 'image' => 'naturalpop5.jpg']
        ];

        foreach ($spots as $spot) {
            TouristSpot::create($spot);
        }
    }
}
