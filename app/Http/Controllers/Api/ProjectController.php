<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = $request->user();

        $projects = Project::query()
            ->visibleTo($user)
            ->with(['manager:id,name,minecraft_username', 'workers:id,name,minecraft_username'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    public function show(Project $project): ProjectResource
    {
        $this->authorize('view', $project);

        return new ProjectResource($project->load([
            'manager:id,name,minecraft_username',
            'workers:id,name,minecraft_username',
            'tasks.assignedWorker:id,name,minecraft_username',
            'projectResources.resource:id,name,unit',
            'infrastructures',
        ]));
    }
}
