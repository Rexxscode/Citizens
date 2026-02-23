<?php

namespace Tests\Unit;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectProgressTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_refresh_progress_uses_average_task_progress(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $manager = User::factory()->create();
        $manager->assignRole('project_manager');

        $worker = User::factory()->create();
        $worker->assignRole('worker');

        $project = Project::query()->create([
            'manager_id' => $manager->id,
            'name' => 'Mega Base Core',
            'server_name' => 'Citizens-Test',
            'status' => 'planning',
            'difficulty_level' => 4,
            'difficulty_rating' => 4,
            'risk_indicator' => 'high',
            'infrastructure_tier' => 'legendary',
            'approval_status' => 'pending',
        ]);

        Task::query()->create([
            'project_id' => $project->id,
            'created_by' => $manager->id,
            'assigned_worker_id' => $worker->id,
            'title' => 'Phase 1',
            'priority' => 'high',
            'status' => 'in_progress',
            'progress_percentage' => 40,
        ]);

        Task::query()->create([
            'project_id' => $project->id,
            'created_by' => $manager->id,
            'assigned_worker_id' => $worker->id,
            'title' => 'Phase 2',
            'priority' => 'high',
            'status' => 'backlog',
            'progress_percentage' => 20,
        ]);

        $project->refreshProgress();

        $project->refresh();

        $this->assertSame(30, $project->progress_percentage);
        $this->assertSame('in_progress', $project->status);
    }
}
