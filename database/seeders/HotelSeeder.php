<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Hotel;

class HotelSeeder extends Seeder
{
    public function run(): void
    {
        Hotel::create([
            'name' => 'La Union Paradise Hotel',
            'common_rooms' => 10,
            'standard_rooms' => 8,
            'premium_rooms' => 5,
            'shuttles' => 5,
        ]);
    }
}
