<?php

namespace App\Policies;

use App\Models\ResourceItem;
use App\Models\User;

class ResourceItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'project_manager', 'worker']);
    }

    public function view(User $user, ResourceItem $resource): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'project_manager']);
    }

    public function update(User $user, ResourceItem $resource): bool
    {
        return $user->hasAnyRole(['admin', 'project_manager']);
    }

    public function delete(User $user, ResourceItem $resource): bool
    {
        return $user->hasRole('admin');
    }
}
