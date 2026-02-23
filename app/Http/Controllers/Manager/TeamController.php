<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class TeamController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var User $manager */
        $manager = $request->user();

        $projectIds = Project::query()
            ->where('manager_id', $manager->id)
            ->pluck('id');

        $workerIds = DB::table('project_user')
            ->join('projects', 'projects.id', '=', 'project_user.project_id')
            ->where('projects.manager_id', $manager->id)
            ->where('project_user.assignment_role', 'worker')
            ->distinct()
            ->pluck('project_user.user_id');

        $taskStats = Task::query()
            ->whereIn('project_id', $projectIds)
            ->whereIn('assigned_worker_id', $workerIds)
            ->selectRaw("
                assigned_worker_id,
                COUNT(*) as total_tasks,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_tasks,
                SUM(CASE WHEN status IN ('backlog', 'in_progress', 'review', 'blocked') THEN 1 ELSE 0 END) as active_tasks,
                ROUND(AVG(progress_percentage), 0) as average_progress
            ")
            ->groupBy('assigned_worker_id')
            ->get()
            ->keyBy('assigned_worker_id');

        $workers = User::query()
            ->whereIn('id', $workerIds)
            ->select(['id', 'name', 'minecraft_username', 'xp', 'skill_level', 'achievement_points'])
            ->orderByDesc('xp')
            ->get()
            ->map(function (User $worker) use ($taskStats): array {
                $stats = $taskStats->get($worker->id);
                $totalTasks = (int) ($stats?->total_tasks ?? 0);
                $completedTasks = (int) ($stats?->completed_tasks ?? 0);

                return [
                    'id' => $worker->id,
                    'name' => $worker->name,
                    'minecraft_username' => $worker->minecraft_username,
                    'xp' => $worker->xp,
                    'skill_level' => $worker->skill_level,
                    'achievement_points' => $worker->achievement_points,
                    'total_tasks' => $totalTasks,
                    'completed_tasks' => $completedTasks,
                    'active_tasks' => (int) ($stats?->active_tasks ?? 0),
                    'average_progress' => (int) ($stats?->average_progress ?? 0),
                    'completion_rate' => $totalTasks > 0
                        ? (int) round(($completedTasks / $totalTasks) * 100)
                        : 0,
                ];
            })
            ->values();

        return Inertia::render('Manager/Team/Index', [
            'workers' => $workers,
            'summary' => [
                'team_size' => $workers->count(),
                'active_tasks' => $workers->sum('active_tasks'),
                'completed_tasks' => $workers->sum('completed_tasks'),
                'average_progress' => (int) round($workers->avg('average_progress') ?? 0),
            ],
        ]);
    }
}
