<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagerProjectFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_project_and_assign_worker(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $manager = User::factory()->create(['email_verified_at' => now()]);
        $manager->assignRole('project_manager');

        $worker = User::factory()->create();
        $worker->assignRole('worker');

        $payload = [
            'name' => 'Automated Railway Grid',
            'description' => 'Build a multi-district railway line',
            'server_name' => 'Citizens-Test',
            'world_x' => 120,
            'world_y' => 70,
            'world_z' => -45,
            'estimated_completion' => now()->addDays(15)->toDateString(),
            'status' => 'planning',
            'difficulty_level' => 4,
            'risk_indicator' => 'medium',
            'infrastructure_tier' => 'advanced',
            'difficulty_rating' => 4,
            'resource_requirements' => [],
            'worker_ids' => [$worker->id],
        ];

        $this->actingAs($manager)
            ->post(route('manager.projects.store'), $payload)
            ->assertRedirect();

        $project = Project::query()->where('name', 'Automated Railway Grid')->first();

        $this->assertNotNull($project);
        $this->assertDatabaseHas('project_user', [
            'project_id' => $project->id,
            'user_id' => $worker->id,
            'assignment_role' => 'worker',
        ]);
    }
}
