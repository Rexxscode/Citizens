<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        /** @var User $manager */
        $manager = auth()->user();

        $projectIds = Project::query()
            ->where('manager_id', $manager->id)
            ->pluck('id');

        $stats = [
            'active_projects' => Project::query()->whereIn('id', $projectIds)->whereIn('status', ['planning', 'in_progress', 'delayed'])->count(),
            'completed_projects' => Project::query()->whereIn('id', $projectIds)->where('status', 'completed')->count(),
            'team_size' => DB::table('project_user')->whereIn('project_id', $projectIds)->where('assignment_role', 'worker')->distinct('user_id')->count('user_id'),
            'task_completion_rate' => (int) round(Task::query()->whereIn('project_id', $projectIds)->avg('progress_percentage') ?? 0),
        ];

        $nearestDeadlines = Task::query()
            ->whereIn('project_id', $projectIds)
            ->whereNotNull('deadline')
            ->whereIn('status', ['backlog', 'in_progress', 'review'])
            ->orderBy('deadline')
            ->with(['project:id,name', 'assignedWorker:id,name,minecraft_username'])
            ->limit(8)
            ->get();

        $kanbanSnapshot = Task::query()
            ->whereIn('project_id', $projectIds)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return Inertia::render('Manager/Dashboard', [
            'stats' => $stats,
            'projectIds' => $projectIds->values(),
            'nearestDeadlines' => $nearestDeadlines,
            'kanbanSnapshot' => $kanbanSnapshot,
        ]);
    }
}
