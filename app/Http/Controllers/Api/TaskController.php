<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TaskProgressRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    public function __construct(private readonly TaskService $taskService)
    {
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        /** @var User $user */
        $user = $request->user();

        $tasks = Task::query()
            ->when($user->hasRole('project_manager'), fn ($query) => $query->forManager($user))
            ->when($user->hasRole('worker'), fn ($query) => $query->forWorker($user))
            ->with(['project:id,name,status', 'assignedWorker:id,name,minecraft_username'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return TaskResource::collection($tasks);
    }

    public function show(Task $task): TaskResource
    {
        $this->authorize('view', $task);

        return new TaskResource($task->load([
            'project:id,name,status,server_name',
            'assignedWorker:id,name,minecraft_username',
            'comments.user:id,name,minecraft_username',
            'resourceUsages.resource:id,name,unit',
        ]));
    }

    public function updateProgress(TaskProgressRequest $request, Task $task): TaskResource
    {
        $this->authorize('updateProgress', $task);

        /** @var User $actor */
        $actor = $request->user();

        $task = $this->taskService->updateProgress($task, $request->validated(), $actor);

        return new TaskResource($task);
    }
}
