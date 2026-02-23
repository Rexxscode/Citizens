// database/seeders/TaskSeeder.php
<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // Tasks for City Hall project
        Task::create([
            'title' => 'Clear building area',
            'description' => 'Clear 50x50 area for city hall foundation',
            'project_id' => 1,
            'worker_id' => 3, // Worker 1
            'status' => 'completed',
            'priority' => 'medium',
            'location_x' => 100,
            'location_y' => 64,
            'location_z' => 200,
            'dimension' => 'overworld',
            'deadline' => now()->subDays(20),
            'estimated_hours' => 8,
            'actual_hours' => 10,
            'materials_needed' => json_encode(['shovel', 'pickaxe', 'axe']),
            'completed_at' => now()->subDays(21),
        ]);

        Task::create([
            'title' => 'Build foundation',
            'description' => 'Build 10-block deep foundation with stone bricks',
            'project_id' => 1,
            'worker_id' => 3,
            'status' => 'in_progress',
            'priority' => 'high',
            'location_x' => 100,
            'location_y' => 64,
            'location_z' => 200,
            'dimension' => 'overworld',
            'deadline' => now()->addDays(7),
            'estimated_hours' => 24,
            'actual_hours' => 16,
            'materials_needed' => json_encode(['stone_bricks', 'concrete', 'iron_bars']),
        ]);

        Task::create([
            'title' => 'Design interior',
            'description' => 'Design and decorate interior rooms',
            'project_id' => 1,
            'worker_id' => 4, // Worker 2
            'status' => 'pending',
            'priority' => 'medium',
            'location_x' => 100,
            'location_y' => 64,
            'location_z' => 200,
            'dimension' => 'overworld',
            'deadline' => now()->addDays(21),
            'estimated_hours' => 40,
            'materials_needed' => json_encode(['oak_wood', 'glass', 'carpet', 'torch']),
        ]);

        // Tasks for Highway project
        Task::create([
            'title' => 'Survey route',
            'description' => 'Survey optimal route for main highway',
            'project_id' => 2,
            'worker_id' => 5, // Worker 3
            'status' => 'pending',
            'priority' => 'low',
            'location_x' => 0,
            'location_y' => 64,
            'location_z' => 0,
            'dimension' => 'overworld',
            'deadline' => now()->addDays(14),
            'estimated_hours' => 12,
            'materials_needed' => json_encode(['map', 'compass', 'paper']),
        ]);
    }
}w
