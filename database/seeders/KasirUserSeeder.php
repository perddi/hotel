<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class KasirUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kasir@example.com'],
            [
                'name' => 'Kasir Utama',
                'username' => 'kasir',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir'
            ]
        );
    }
}
