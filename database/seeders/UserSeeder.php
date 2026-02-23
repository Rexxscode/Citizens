// database/seeders/UserSeeder.php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Admin Kota',
            'email' => 'admin@minecraft.com',
            'password' => Hash::make('password'),
            'minecraft_username' => 'CityOwner',
            'avatar_url' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=admin',
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Create Project Manager
        $manager = User::create([
            'name' => 'Project Manager',
            'email' => 'manager@minecraft.com',
            'password' => Hash::make('password'),
            'minecraft_username' => 'BuildMaster',
            'avatar_url' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=manager',
            'is_active' => true,
        ]);
        $manager->assignRole('manager');

        // Create Workers
        $workers = [
            [
                'name' => 'Worker 1',
                'email' => 'worker1@minecraft.com',
                'password' => Hash::make('password'),
                'minecraft_username' => 'BuilderBob',
                'avatar_url' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=worker1',
            ],
            [
                'name' => 'Worker 2',
                'email' => 'worker2@minecraft.com',
                'password' => Hash::make('password'),
                'minecraft_username' => 'MinerMike',
                'avatar_url' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=worker2',
            ],
            [
                'name' => 'Worker 3',
                'email' => 'worker3@minecraft.com',
                'password' => Hash::make('password'),
                'minecraft_username' => 'RedstoneRita',
                'avatar_url' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=worker3',
            ],
        ];

        foreach ($workers as $workerData) {
            $worker = User::create($workerData);
            $worker->assignRole('worker');
        }
    }
}
