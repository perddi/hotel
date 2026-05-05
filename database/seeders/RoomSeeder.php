<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Room::create([
            'room_type_id' => 1,
            'room_number' => '101',
            'status' => 'available',
        ]);

        Room::create([
            'room_type_id' => 2,
            'room_number' => '201',
            'status' => 'available',
        ]);

        Room::create([
            'room_type_id' => 3,
            'room_number' => '301',
            'status' => 'available',
        ]);
    }
}
