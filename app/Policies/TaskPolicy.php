<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'project_manager', 'worker']);
    }

    public function view(User $user, Task $task): bool
    {
        return $user->hasRole('admin')
            || $task->project?->manager_id === $user->id
            || $task->assigned_worker_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'project_manager']);
    }

    public function update(User $user, Task $task): bool
    {
        return $user->hasRole('admin') || $task->project?->manager_id === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $this->update($user, $task);
    }

    public function updateProgress(User $user, Task $task): bool
    {
        return $user->hasRole('admin')
            || $task->project?->manager_id === $user->id
            || $task->assigned_worker_id === $user->id;
    }

    public function comment(User $user, Task $task): bool
    {
        return $this->updateProgress($user, $task);
    }
}
