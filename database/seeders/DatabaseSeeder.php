<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(['email' => 'admin@hotel.com'], [
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create staff user
        User::updateOrCreate(['email' => 'staff@hotel.com'], [
            'name' => 'Staf Hotel',
            'username' => 'staff',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        // Create Room Types
        $ocean = RoomType::updateOrCreate(
            ['name' => 'Ocean View'], 
            [
                'description' => 'Kamar elegan dengan pemandangan langsung ke lautan lepas, dari lantai 1 sampai 3.',
                'price' => 1200000,
            ]
        );

        $deluxe = RoomType::updateOrCreate(
            ['name' => 'Deluxe Room'], 
            [
                'description' => 'Kamar luas dengan fasilitas premium di lantai 4.',
                'price' => 2000000,
            ]
        );

        $president = RoomType::updateOrCreate(
            ['name' => 'Presidential Suite'], 
            [
                'description' => 'Suite super mewah dengan fasilitas eksklusif di lantai 5.',
                'price' => 5000000,
            ]
        );

        // Hapus semua kamar lama sebelum membuat yang baru agar tidak duplikat
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Room::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Ocean Room: Lantai 1-3 (Total 60 kamar -> 20 kamar per lantai)
        for ($floor = 1; $floor <= 3; $floor++) {
            for ($roomNum = 1; $roomNum <= 20; $roomNum++) {
                $formattedNum = sprintf('%d%02d', $floor, $roomNum); // ex: 101, 102, ... 320
                Room::create([
                    'room_type_id' => $ocean->id,
                    'room_number' => $formattedNum,
                    'status' => 'available',
                ]);
            }
        }

        // 2. Deluxe Room: Lantai 4 (Total 30 kamar)
        for ($roomNum = 1; $roomNum <= 30; $roomNum++) {
            $formattedNum = sprintf('4%02d', $roomNum); // 401 - 430
            Room::create([
                'room_type_id' => $deluxe->id,
                'room_number' => $formattedNum,
                'status' => 'available',
            ]);
        }

        // 3. President Room: Lantai 5 (Total 10 kamar)
        for ($roomNum = 1; $roomNum <= 10; $roomNum++) {
            $formattedNum = sprintf('5%02d', $roomNum); // 501 - 510
            Room::create([
                'room_type_id' => $president->id,
                'room_number' => $formattedNum,
                'status' => 'available',
            ]);
        }

        // Create Restaurant Menus
        \App\Models\RestaurantMenu::firstOrCreate(
            ['name' => 'Nasi Goreng Spesial'],
            [
                'description' => 'Nasi goreng khas Cendana dengan telur mata sapi, ayam suwir, sate lilit, dan kerupuk udang.',
                'price' => 75000,
            ]
        );

        \App\Models\RestaurantMenu::firstOrCreate(
            ['name' => 'Beef Steak Premium'],
            [
                'description' => 'Steak daging sapi pilihan disajikan dengan kentang tumbuk, sayuran panggang, dan saus mushroom.',
                'price' => 250000,
            ]
        );

        \App\Models\RestaurantMenu::firstOrCreate(
            ['name' => 'Spaghetti Bolognese'],
            [
                'description' => 'Pasta klasik Italia dengan saus daging sapi dan taburan keju parmesan.',
                'price' => 85000,
            ]
        );

        \App\Models\RestaurantMenu::firstOrCreate(
            ['name' => 'Tropical Fresh Juice'],
            [
                'description' => 'Campuran buah tropis segar (mangga, jeruk, nanas) yang menyegarkan.',
                'price' => 45000,
            ]
        );
    }
}
