<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'project_manager', 'worker']);
    }

    public function view(User $user, Project $project): bool
    {
        return $user->hasRole('admin')
            || $project->manager_id === $user->id
            || $project->workers()->where('users.id', $user->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'project_manager']);
    }

    public function update(User $user, Project $project): bool
    {
        return $user->hasRole('admin') || $project->manager_id === $user->id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->hasRole('admin') || $project->manager_id === $user->id;
    }

    public function approve(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
