// database/seeders/CitySeeder.php
<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        City::create([
            'name' => 'Minecraft Metropolis',
            'description' => 'Kota utama dengan berbagai fasilitas modern',
            'seed' => '-123456789',
            'minecraft_version' => '1.20.1',
            'mode' => 'survival',
            'status' => 'active',
            'world_size' => 2000,
            'owner_id' => 1, // Admin
            'banner_url' => 'https://via.placeholder.com/1200x400/2d3748/ffffff?text=Minecraft+Metropolis',
            'settings' => json_encode([
                'pvp_enabled' => false,
                'keep_inventory' => true,
                'weather_cycle' => true,
                'mob_spawning' => true,
            ]),
        ]);

        City::create([
            'name' => 'Creative Paradise',
            'description' => 'Kota kreatif untuk membangun tanpa batas',
            'seed' => '987654321',
            'minecraft_version' => '1.20.1',
            'mode' => 'creative',
            'status' => 'active',
            'world_size' => 1500,
            'owner_id' => 1,
            'banner_url' => 'https://via.placeholder.com/1200x400/2f855a/ffffff?text=Creative+Paradise',
            'settings' => json_encode([
                'pvp_enabled' => false,
                'keep_inventory' => true,
                'weather_cycle' => false,
                'mob_spawning' => false,
            ]),
        ]);
    }
}
