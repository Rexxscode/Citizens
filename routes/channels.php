<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('users.{id}', function ($user, int $id) {
    return $user->id === $id;
});

Broadcast::channel('App.Models.User.{id}', function ($user, int $id) {
    return $user->id === $id;
});

Broadcast::channel('projects.{projectId}', function ($user, int $projectId) {
    return $user->hasRole('admin')
        || $user->managedProjects()->whereKey($projectId)->exists()
        || $user->assignedProjects()->whereKey($projectId)->exists();
});
