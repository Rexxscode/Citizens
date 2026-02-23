<?php

namespace Database\Seeders;

use App\Models\Achievement;
use App\Models\ActivityLog;
use App\Models\Infrastructure;
use App\Models\Project;
use App\Models\ProjectResource;
use App\Models\ResourceItem;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TaskResourceUsage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CitizensDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrCreate([
            'email' => 'admin@citizens.local',
        ], [
            'name' => 'Admin Overseer',
            'password' => Hash::make('password'),
            'minecraft_username' => 'DiamondCouncil',
            'xp' => 5000,
            'skill_level' => 15,
            'achievement_points' => 240,
        ]);
        $admin->assignRole('admin');

        $manager = User::query()->firstOrCreate([
            'email' => 'manager@citizens.local',
        ], [
            'name' => 'Project Manager Prime',
            'password' => Hash::make('password'),
            'minecraft_username' => 'EmeraldArchitect',
            'xp' => 2400,
            'skill_level' => 6,
            'achievement_points' => 90,
        ]);
        $manager->assignRole('project_manager');

        $workers = collect([
            ['name' => 'Builder Nova', 'email' => 'worker1@citizens.local', 'minecraft_username' => 'NovaCrafter'],
            ['name' => 'Redstone Flux', 'email' => 'worker2@citizens.local', 'minecraft_username' => 'FluxLogic'],
            ['name' => 'Railway Orion', 'email' => 'worker3@citizens.local', 'minecraft_username' => 'OrionTracks'],
        ])->map(function (array $data): User {
            $user = User::query()->firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'minecraft_username' => $data['minecraft_username'],
                    'xp' => 600,
                    'skill_level' => 2,
                    'achievement_points' => 20,
                ],
            );

            $user->assignRole('worker');

            return $user;
        });

        $resourceSeeds = [
            ['name' => 'Diamond', 'slug' => 'diamond', 'rarity' => 'legendary', 'stock' => 1200],
            ['name' => 'Iron', 'slug' => 'iron', 'rarity' => 'common', 'stock' => 25000],
            ['name' => 'Redstone', 'slug' => 'redstone', 'rarity' => 'uncommon', 'stock' => 18000],
            ['name' => 'Netherite', 'slug' => 'netherite', 'rarity' => 'legendary', 'stock' => 220],
            ['name' => 'Emerald', 'slug' => 'emerald', 'rarity' => 'epic', 'stock' => 3200],
            ['name' => 'Oak Wood', 'slug' => 'oak-wood', 'rarity' => 'common', 'stock' => 28000],
        ];

        $resources = collect($resourceSeeds)->map(function (array $resource): ResourceItem {
            return ResourceItem::query()->firstOrCreate(
                ['slug' => $resource['slug']],
                [
                    'name' => $resource['name'],
                    'category' => 'minecraft-core',
                    'rarity' => $resource['rarity'],
                    'unit' => 'units',
                    'global_stock' => $resource['stock'],
                    'reserved_stock' => 0,
                    'threshold' => 100,
                ],
            );
        });

        $achievementSeeds = [
            ['name' => 'Rookie Builder', 'code' => 'rookie_builder', 'tier' => 'bronze', 'xp_reward' => 200],
            ['name' => 'Architect Prime', 'code' => 'architect_prime', 'tier' => 'gold', 'xp_reward' => 500],
            ['name' => 'Diamond Engineer', 'code' => 'diamond_engineer', 'tier' => 'diamond', 'xp_reward' => 1000],
        ];

        foreach ($achievementSeeds as $achievement) {
            Achievement::query()->firstOrCreate(
                ['code' => $achievement['code']],
                [
                    'name' => $achievement['name'],
                    'description' => $achievement['name'].' badge unlocked',
                    'tier' => $achievement['tier'],
                    'xp_reward' => $achievement['xp_reward'],
                ],
            );
        }

        $projectSpecs = [
            [
                'name' => 'SMP Spawn Hub Revamp',
                'description' => 'Modern spawn hub with portal nexus and command services.',
                'server_name' => 'Citizens-SMP',
                'coords' => [0, 80, 0],
                'tier' => 'legendary',
                'risk' => 'high',
                'difficulty' => 5,
            ],
            [
                'name' => 'City Build Sky Railway',
                'description' => 'Railway system connecting districts and market core.',
                'server_name' => 'Citizens-City',
                'coords' => [520, 90, -220],
                'tier' => 'advanced',
                'risk' => 'medium',
                'difficulty' => 4,
            ],
            [
                'name' => 'Villager Trading Hall MK-IV',
                'description' => 'Automated trading hall with sorting and workstation routing.',
                'server_name' => 'Citizens-Trade',
                'coords' => [-300, 72, 160],
                'tier' => 'advanced',
                'risk' => 'low',
                'difficulty' => 3,
            ],
        ];

        foreach ($projectSpecs as $index => $spec) {
            $project = Project::query()->firstOrCreate(
                ['name' => $spec['name']],
                [
                    'manager_id' => $manager->id,
                    'approved_by' => $admin->id,
                    'description' => $spec['description'],
                    'server_name' => $spec['server_name'],
                    'world_x' => $spec['coords'][0],
                    'world_y' => $spec['coords'][1],
                    'world_z' => $spec['coords'][2],
                    'estimated_completion' => now()->addDays(45 + $index * 20)->toDateString(),
                    'status' => $index === 0 ? 'in_progress' : 'planning',
                    'difficulty_level' => $spec['difficulty'],
                    'difficulty_rating' => $spec['difficulty'],
                    'risk_indicator' => $spec['risk'],
                    'infrastructure_tier' => $spec['tier'],
                    'approval_status' => 'approved',
                    'approved_at' => now()->subDays(2),
                    'resource_requirements' => [
                        ['resource' => 'diamond', 'estimated' => 128],
                        ['resource' => 'iron', 'estimated' => 3000],
                    ],
                ],
            );

            $project->members()->syncWithoutDetaching(
                $workers->mapWithKeys(fn (User $worker) => [
                    $worker->id => [
                        'assignment_role' => 'worker',
                        'joined_at' => now(),
                    ],
                ])->all(),
            );

            $infrastructure = Infrastructure::query()->firstOrCreate(
                ['project_id' => $project->id, 'name' => $spec['name'].' Core Infrastructure'],
                [
                    'type' => match ($index) {
                        0 => 'smp',
                        1 => 'railway_system',
                        default => 'villager_trading_hall',
                    },
                    'tier' => $spec['tier'],
                    'status' => $index === 0 ? 'building' : 'planned',
                    'priority' => $index === 0 ? 'critical' : 'high',
                    'x' => $spec['coords'][0],
                    'y' => $spec['coords'][1],
                    'z' => $spec['coords'][2],
                    'description' => $spec['description'],
                ],
            );

            foreach ($resources->random(3) as $resource) {
                ProjectResource::query()->firstOrCreate(
                    [
                        'project_id' => $project->id,
                        'resource_id' => $resource->id,
                    ],
                    [
                        'allocated_quantity' => random_int(200, 1200),
                        'used_quantity' => random_int(20, 180),
                    ],
                );
            }

            foreach ($workers as $workerIndex => $worker) {
                $task = Task::query()->firstOrCreate(
                    [
                        'project_id' => $project->id,
                        'title' => $spec['name'].' - Work Package '.($workerIndex + 1),
                    ],
                    [
                        'infrastructure_id' => $infrastructure->id,
                        'created_by' => $manager->id,
                        'assigned_worker_id' => $worker->id,
                        'description' => 'Execute construction package for '.$spec['name'],
                        'priority' => $workerIndex === 0 ? 'critical' : 'high',
                        'status' => $workerIndex === 0 ? 'in_progress' : 'backlog',
                        'deadline' => now()->addDays(10 + $workerIndex * 3),
                        'progress_percentage' => $workerIndex === 0 ? 45 : 0,
                        'estimated_hours' => 20 + $workerIndex * 6,
                    ],
                );

                TaskComment::query()->firstOrCreate([
                    'task_id' => $task->id,
                    'user_id' => $worker->id,
                    'comment' => 'Ready to deploy materials and start build phase.',
                ]);

                $resource = $resources->random();

                TaskResourceUsage::query()->firstOrCreate(
                    [
                        'task_id' => $task->id,
                        'resource_id' => $resource->id,
                        'recorded_by' => $worker->id,
                    ],
                    [
                        'quantity_used' => random_int(16, 64),
                        'notes' => 'Initial construction batch',
                    ],
                );
            }

            $project->refreshProgress();

            ActivityLog::query()->firstOrCreate([
                'actor_id' => $manager->id,
                'action' => 'seed.project_initialized',
                'subject_type' => Project::class,
                'subject_id' => $project->id,
            ], [
                'description' => 'Demo project initialized',
                'properties' => ['source' => 'CitizensDemoSeeder'],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder',
            ]);
        }
    }
}
