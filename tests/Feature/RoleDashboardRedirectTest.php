<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_redirected_to_filament_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->create(['email_verified_at' => now()]);
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertRedirect(route('filament.admin.pages.dashboard', absolute: false));
    }

    public function test_project_manager_is_redirected_to_manager_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $manager = User::factory()->create(['email_verified_at' => now()]);
        $manager->assignRole('project_manager');

        $this->actingAs($manager)
            ->get('/dashboard')
            ->assertRedirect(route('manager.dashboard', absolute: false));
    }

    public function test_worker_is_redirected_to_worker_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $worker = User::factory()->create(['email_verified_at' => now()]);
        $worker->assignRole('worker');

        $this->actingAs($worker)
            ->get('/dashboard')
            ->assertRedirect(route('worker.dashboard', absolute: false));
    }
}
