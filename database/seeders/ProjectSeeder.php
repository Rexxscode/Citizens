// database/seeders/ProjectSeeder.php
<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'name' => 'City Hall',
            'description' => 'Pembangunan balai kota dengan desain modern',
            'city_id' => 1,
            'manager_id' => 2, // Project Manager
            'type' => 'building',
            'status' => 'on_progress',
            'progress' => 65,
            'priority' => 'high',
            'location_x' => 100,
            'location_y' => 64,
            'location_z' => 200,
            'dimension' => 'overworld',
            'start_date' => now()->subDays(30),
            'deadline' => now()->addDays(30),
            'budget' => 50000,
            'actual_cost' => 32000,
        ]);

        Project::create([
            'name' => 'Main Highway',
            'description' => 'Pembangunan jalan raya utama menghubungkan distrik',
            'city_id' => 1,
            'manager_id' => 2,
            'type' => 'road',
            'status' => 'planning',
            'progress' => 10,
            'priority' => 'medium',
            'location_x' => 0,
            'location_y' => 64,
            'location_z' => 0,
            'dimension' => 'overworld',
            'start_date' => now()->addDays(7),
            'deadline' => now()->addDays(60),
            'budget' => 20000,
            'actual_cost' => 0,
        ]);

        Project::create([
            'name' => 'Automatic Farm System',
            'description' => 'Sistem farm otomatis dengan redstone',
            'city_id' => 1,
            'manager_id' => 2,
            'type' => 'redstone',
            'status' => 'completed',
            'progress' => 100,
            'priority' => 'low',
            'location_x' => -150,
            'location_y' => 64,
            'location_z' => 50,
            'dimension' => 'overworld',
            'start_date' => now()->subDays(60),
            'deadline' => now()->subDays(30),
            'budget' => 15000,
            'actual_cost' => 12000,
        ]);
    }
}
