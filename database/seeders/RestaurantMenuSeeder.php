<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestaurantMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        \App\Models\RestaurantMenu::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
        
        $menus = [
            // Pagi - Berat
            [
                'name' => 'Nasi Goreng Spesial',
                'meal_time' => 'makan_pagi',
                'item_type' => 'makanan_berat',
                'description' => 'Nasi goreng dengan telur mata sapi, sosis, dan kerupuk udang.',
                'price' => 45000,
                'foto_url' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?auto=format&fit=crop&w=400&q=80',
            ],
            // Pagi - Minuman
            [
                'name' => 'Kopi Hitam Nusantara',
                'meal_time' => 'makan_pagi',
                'item_type' => 'minuman',
                'description' => 'Kopi hitam murni dari biji kopi pilihan.',
                'price' => 20000,
                'foto_url' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=400&q=80',
            ],
            // Siang - Berat
            [
                'name' => 'Nasi Rames Nusantara',
                'meal_time' => 'makan_siang',
                'item_type' => 'makanan_berat',
                'description' => 'Nasi putih dengan rendang daging, ayam goreng, sayur nangka, dan sambal ijo.',
                'price' => 85000,
                'foto_url' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=400&q=80',
            ],
            // Siang - Buah
            [
                'name' => 'Potongan Buah Segar',
                'meal_time' => 'makan_siang',
                'item_type' => 'buah_buahan',
                'description' => 'Potongan buah melon, semangka, pepaya, dan nanas segar.',
                'price' => 35000,
                'foto_url' => 'https://images.unsplash.com/photo-1610832958506-aa56368176cf?auto=format&fit=crop&w=400&q=80',
            ],
            // Malam - Berat
            [
                'name' => 'Steak Tenderloin',
                'meal_time' => 'makan_malam',
                'item_type' => 'makanan_berat',
                'description' => 'Steak tenderloin disajikan dengan saus lada hitam dan kentang tumbuk.',
                'price' => 150000,
                'foto_url' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=400&q=80',
            ],
            // Malam - Dessert Anak
            [
                'name' => 'Es Krim Sundae Ceria',
                'meal_time' => 'makan_malam',
                'item_type' => 'dessert',
                'description' => 'Es krim vanila dan cokelat dengan topping cokelat leleh dan ceri.',
                'price' => 45000,
                'foto_url' => 'https://images.unsplash.com/photo-1563805042-7684c8a9e9ce?auto=format&fit=crop&w=400&q=80',
            ],
            // Malam - Minuman
            [
                'name' => 'Jus Mangga Manis',
                'meal_time' => 'makan_malam',
                'item_type' => 'minuman',
                'description' => 'Jus mangga harum manis segar.',
                'price' => 30000,
                'foto_url' => 'https://images.unsplash.com/photo-1621263764928-df1444c5e859?auto=format&fit=crop&w=400&q=80',
            ],
        ];

        foreach ($menus as $menu) {
            \App\Models\RestaurantMenu::create($menu);
        }
    }
}
