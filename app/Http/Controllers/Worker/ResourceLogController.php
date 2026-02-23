<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Models\TaskResourceUsage;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ResourceLogController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var User $worker */
        $worker = $request->user();

        $usageLogs = TaskResourceUsage::query()
            ->where('recorded_by', $worker->id)
            ->with([
                'resource:id,name,unit',
                'task:id,project_id,title',
                'task.project:id,name',
            ])
            ->latest()
            ->paginate(15)
            ->withQueryString()
            ->through(fn (TaskResourceUsage $usage): array => [
                'id' => $usage->id,
                'quantity_used' => (int) $usage->quantity_used,
                'notes' => $usage->notes,
                'created_at' => $usage->created_at,
                'resource' => [
                    'name' => $usage->resource?->name,
                    'unit' => $usage->resource?->unit,
                ],
                'task' => [
                    'id' => $usage->task?->id,
                    'title' => $usage->task?->title,
                    'project_name' => $usage->task?->project?->name,
                ],
            ]);

        $resourceSummary = TaskResourceUsage::query()
            ->where('recorded_by', $worker->id)
            ->selectRaw('resource_id, SUM(quantity_used) as total_used')
            ->groupBy('resource_id')
            ->with('resource:id,name,unit')
            ->orderByDesc('total_used')
            ->get()
            ->map(fn (TaskResourceUsage $usage): array => [
                'resource_id' => $usage->resource_id,
                'name' => $usage->resource?->name ?? 'Unknown Resource',
                'unit' => $usage->resource?->unit ?? 'unit',
                'total_used' => (int) $usage->total_used,
            ])
            ->values();

        return Inertia::render('Worker/Resources/Index', [
            'usageLogs' => $usageLogs,
            'resourceSummary' => $resourceSummary,
            'summary' => [
                'resource_types' => $resourceSummary->count(),
                'total_records' => $usageLogs->total(),
                'total_used' => (int) $resourceSummary->sum('total_used'),
            ],
        ]);
    }
}
