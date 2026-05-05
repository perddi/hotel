<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RoomType::create([
            'type_name' => 'Standard Room',
            'description' => 'Comfortable room with basic amenities.',
            'price_per_night' => 100.00,
            'capacity' => 2,
        ]);

        RoomType::create([
            'type_name' => 'Deluxe Room',
            'description' => 'Spacious room with premium amenities.',
            'price_per_night' => 150.00,
            'capacity' => 3,
        ]);

        RoomType::create([
            'type_name' => 'Suite',
            'description' => 'Luxury suite with ocean view.',
            'price_per_night' => 250.00,
            'capacity' => 4,
        ]);
    }
}
