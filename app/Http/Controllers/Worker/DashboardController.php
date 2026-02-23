<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        /** @var User $worker */
        $worker = auth()->user();

        $stats = [
            'active_tasks' => Task::query()->forWorker($worker)->whereIn('status', ['backlog', 'in_progress', 'review', 'blocked'])->count(),
            'completed_tasks' => Task::query()->forWorker($worker)->where('status', 'completed')->count(),
            'average_progress' => (int) round(Task::query()->forWorker($worker)->avg('progress_percentage') ?? 0),
            'xp' => $worker->xp,
            'skill_level' => $worker->skill_level,
        ];

        $tasks = Task::query()
            ->forWorker($worker)
            ->with('project:id,name,server_name')
            ->whereIn('status', ['backlog', 'in_progress', 'review', 'blocked'])
            ->orderBy('deadline')
            ->limit(8)
            ->get();

        return Inertia::render('Worker/Dashboard', [
            'stats' => $stats,
            'projectIds' => Task::query()->forWorker($worker)->distinct()->pluck('project_id')->values(),
            'activeTasks' => $tasks,
            'notifications' => $worker->notifications()->latest()->limit(6)->get(),
        ]);
    }
}
