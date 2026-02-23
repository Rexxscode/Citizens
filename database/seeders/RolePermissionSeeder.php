<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'users.view', 'users.create', 'users.update', 'users.delete',
            'roles.view', 'roles.manage',
            'permissions.view', 'permissions.manage',
            'projects.view', 'projects.create', 'projects.update', 'projects.delete', 'projects.approve',
            'infrastructures.view', 'infrastructures.manage',
            'tasks.view', 'tasks.create', 'tasks.update', 'tasks.delete', 'tasks.progress.update',
            'resources.view', 'resources.allocate', 'resources.consume', 'resources.manage_global',
            'analytics.view', 'activity_logs.view',
            'reports.export_pdf',
            'notifications.receive',
        ];

        foreach ($permissions as $permission) {
            Permission::query()->firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $adminRole = Role::query()->firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        $managerRole = Role::query()->firstOrCreate(['name' => 'project_manager', 'guard_name' => 'web']);
        $managerRole->syncPermissions([
            'projects.view', 'projects.create', 'projects.update', 'projects.delete',
            'tasks.view', 'tasks.create', 'tasks.update', 'tasks.delete',
            'infrastructures.view', 'infrastructures.manage',
            'resources.view', 'resources.allocate', 'resources.consume',
            'analytics.view',
            'reports.export_pdf',
            'notifications.receive',
        ]);

        $workerRole = Role::query()->firstOrCreate(['name' => 'worker', 'guard_name' => 'web']);
        $workerRole->syncPermissions([
            'tasks.view', 'tasks.progress.update',
            'resources.consume',
            'notifications.receive',
        ]);
    }
}
