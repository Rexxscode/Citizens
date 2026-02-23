<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    public function __construct(
        private readonly ResourceTrackingService $resourceTrackingService,
        private readonly ActivityLogService $activityLogService,
    ) {
    }

    public function paginateForManager(User $manager, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return Project::query()
            ->where('manager_id', $manager->id)
            ->when(Arr::get($filters, 'search'), function (Builder $query, string $search): void {
                $query->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('server_name', 'like', "%{$search}%");
                });
            })
            ->when(Arr::get($filters, 'status'), fn (Builder $query, string $status) => $query->where('status', $status))
            ->with(['workers:id,name,minecraft_username', 'tasks:id,project_id,status,progress_percentage'])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function create(array $data, User $manager): Project
    {
        return DB::transaction(function () use ($data, $manager): Project {
            $project = Project::query()->create([
                ...Arr::except($data, ['worker_ids']),
                'manager_id' => $manager->id,
            ]);

            $this->syncWorkers($project, Arr::get($data, 'worker_ids', []));
            $this->allocateFromRequirements($project, Arr::get($data, 'resource_requirements', []));

            $this->activityLogService->log($manager, 'project.created', $project, 'Project created by manager.', [
                'project_name' => $project->name,
            ]);

            return $project->load(['workers', 'projectResources.resource']);
        });
    }

    public function update(Project $project, array $data, User $manager): Project
    {
        return DB::transaction(function () use ($project, $data, $manager): Project {
            $project->update(Arr::except($data, ['worker_ids']));

            if (array_key_exists('worker_ids', $data)) {
                $this->syncWorkers($project, Arr::get($data, 'worker_ids', []));
            }

            $this->activityLogService->log($manager, 'project.updated', $project, 'Project updated.', [
                'changes' => array_keys($data),
            ]);

            return $project->refresh()->load(['workers', 'projectResources.resource']);
        });
    }

    public function syncWorkers(Project $project, array $workerIds): void
    {
        $payload = collect($workerIds)
            ->mapWithKeys(fn (int|string $id): array => [
                (int) $id => [
                    'assignment_role' => 'worker',
                    'joined_at' => now(),
                ],
            ])
            ->all();

        $project->members()->sync($payload);
    }

    private function allocateFromRequirements(Project $project, array $requirements): void
    {
        foreach ($requirements as $requirement) {
            $resourceId = (int) Arr::get($requirement, 'resource_id');
            $quantity = (int) Arr::get($requirement, 'estimated_quantity', 0);

            if ($resourceId <= 0 || $quantity <= 0) {
                continue;
            }

            $this->resourceTrackingService->allocate($project, $resourceId, $quantity);
        }
    }

    public function kanban(Project $project): array
    {
        return $project->tasks()
            ->with('assignedWorker:id,name,minecraft_username')
            ->orderByDesc('priority')
            ->get()
            ->groupBy('status')
            ->toArray();
    }

    public function timeline(Project $project): array
    {
        return $project->tasks()
            ->select(['id', 'title', 'status', 'deadline', 'progress_percentage'])
            ->orderBy('deadline')
            ->get()
            ->toArray();
    }
}
