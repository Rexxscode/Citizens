<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkerTaskUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_worker_can_upload_proof_image_and_report_file(): void
    {
        Storage::fake('public');
        $this->seed(RolePermissionSeeder::class);

        $manager = User::factory()->create(['email_verified_at' => now()]);
        $manager->assignRole('project_manager');

        $worker = User::factory()->create(['email_verified_at' => now()]);
        $worker->assignRole('worker');

        $project = Project::query()->create([
            'manager_id' => $manager->id,
            'name' => 'Upload Test Project',
            'server_name' => 'Citizens-Test',
            'status' => 'in_progress',
            'difficulty_level' => 3,
            'difficulty_rating' => 3,
            'risk_indicator' => 'medium',
            'infrastructure_tier' => 'basic',
            'approval_status' => 'approved',
        ]);

        $task = Task::query()->create([
            'project_id' => $project->id,
            'created_by' => $manager->id,
            'assigned_worker_id' => $worker->id,
            'title' => 'Upload Work Evidence',
            'priority' => 'high',
            'status' => 'in_progress',
            'progress_percentage' => 10,
        ]);

        $payload = [
            'status' => 'in_progress',
            'progress_percentage' => 50,
            'actual_hours' => 4,
            'proof_image' => UploadedFile::fake()->image('proof.png'),
            'report_file' => UploadedFile::fake()->create('report.pdf', 64, 'application/pdf'),
        ];

        $this->actingAs($worker)
            ->put(route('worker.tasks.progress', $task), $payload)
            ->assertRedirect(route('worker.tasks.show', $task, false));

        $task->refresh();

        $this->assertNotNull($task->screenshot_path);
        $this->assertNotNull($task->report_file_path);
        Storage::disk('public')->assertExists($task->screenshot_path);
        Storage::disk('public')->assertExists($task->report_file_path);
    }
}
