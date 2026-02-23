<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProgressController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var User $worker */
        $worker = $request->user();

        $statusBreakdown = Task::query()
            ->forWorker($worker)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentDeadlines = Task::query()
            ->forWorker($worker)
            ->whereIn('status', ['backlog', 'in_progress', 'review', 'blocked'])
            ->whereNotNull('deadline')
            ->with('project:id,name,server_name')
            ->orderBy('deadline')
            ->limit(8)
            ->get(['id', 'project_id', 'title', 'status', 'progress_percentage', 'deadline']);

        $start = now()->subMonths(5)->startOfMonth();
        $recentlyUpdatedTasks = Task::query()
            ->forWorker($worker)
            ->where('updated_at', '>=', $start)
            ->get(['updated_at', 'progress_percentage']);

        $monthlyTrend = collect(range(0, 5))
            ->map(function (int $offset) use ($start, $recentlyUpdatedTasks): array {
                $monthKey = $start->copy()->addMonths($offset)->format('Y-m');
                $average = (int) round(
                    $recentlyUpdatedTasks
                        ->filter(fn (Task $task): bool => $task->updated_at?->format('Y-m') === $monthKey)
                        ->avg('progress_percentage') ?? 0,
                );

                return [
                    'month' => $monthKey,
                    'average_progress' => $average,
                ];
            })
            ->values();

        return Inertia::render('Worker/Progress/Index', [
            'stats' => [
                'active_tasks' => Task::query()->forWorker($worker)->whereIn('status', ['backlog', 'in_progress', 'review', 'blocked'])->count(),
                'completed_tasks' => Task::query()->forWorker($worker)->where('status', 'completed')->count(),
                'average_progress' => (int) round(Task::query()->forWorker($worker)->avg('progress_percentage') ?? 0),
                'xp' => $worker->xp,
                'skill_level' => $worker->skill_level,
            ],
            'statusBreakdown' => $statusBreakdown,
            'recentDeadlines' => $recentDeadlines,
            'monthlyTrend' => $monthlyTrend,
        ]);
    }
}
