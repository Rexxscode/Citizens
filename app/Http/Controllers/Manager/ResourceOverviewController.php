<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectResource;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ResourceOverviewController extends Controller
{
    public function index(Request $request): Response
    {
        /** @var User $manager */
        $manager = $request->user();

        $projectIds = Project::query()
            ->where('manager_id', $manager->id)
            ->pluck('id');

        $resourceSummaries = ProjectResource::query()
            ->whereIn('project_id', $projectIds)
            ->selectRaw('resource_id, SUM(allocated_quantity) as allocated_total, SUM(used_quantity) as used_total')
            ->groupBy('resource_id')
            ->with('resource:id,name,unit,global_stock,reserved_stock')
            ->orderByDesc('used_total')
            ->get()
            ->map(function (ProjectResource $allocation): array {
                $allocated = (int) $allocation->allocated_total;
                $used = (int) $allocation->used_total;

                return [
                    'resource_id' => $allocation->resource_id,
                    'name' => $allocation->resource?->name ?? 'Unknown Resource',
                    'unit' => $allocation->resource?->unit ?? 'unit',
                    'allocated_total' => $allocated,
                    'used_total' => $used,
                    'remaining_total' => max(0, $allocated - $used),
                    'global_stock' => (int) ($allocation->resource?->global_stock ?? 0),
                    'reserved_stock' => (int) ($allocation->resource?->reserved_stock ?? 0),
                ];
            })
            ->values();

        $projectBreakdown = Project::query()
            ->whereIn('id', $projectIds)
            ->select(['id', 'name', 'status', 'progress_percentage'])
            ->withSum('projectResources as allocated_resources', 'allocated_quantity')
            ->withSum('projectResources as used_resources', 'used_quantity')
            ->orderByDesc('used_resources')
            ->limit(10)
            ->get();

        return Inertia::render('Manager/Resources/Index', [
            'resources' => $resourceSummaries,
            'projects' => $projectBreakdown,
            'summary' => [
                'resource_types' => $resourceSummaries->count(),
                'total_allocated' => (int) $resourceSummaries->sum('allocated_total'),
                'total_used' => (int) $resourceSummaries->sum('used_total'),
                'total_remaining' => (int) $resourceSummaries->sum('remaining_total'),
            ],
        ]);
    }
}
