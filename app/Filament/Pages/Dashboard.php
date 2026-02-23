<?php

namespace App\Filament\Pages;

use App\Models\Project;
use App\Models\ResourceItem;
use App\Models\Task;
use App\Models\User;
use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-command-line';

    protected static string $view = 'filament.pages.dashboard';

    protected static ?string $navigationGroup = 'Global Monitoring';

    protected static ?int $navigationSort = 1;

    public function getTitle(): string
    {
        return 'Citizens Command Dashboard';
    }

    public function getViewData(): array
    {
        $activeProjects = Project::query()->whereIn('status', ['planning', 'in_progress', 'delayed'])->count();
        $resourceUsage = ResourceItem::query()->sum('reserved_stock');
        $globalStock = ResourceItem::query()->sum('global_stock');
        $workerProductivity = (int) round(Task::query()->avg('progress_percentage') ?? 0);
        $onlineWorkers = User::query()->role('worker')->where('is_active', true)->count();

        return [
            'metrics' => [
                'active_projects' => $activeProjects,
                'resource_usage' => $resourceUsage,
                'global_stock' => $globalStock,
                'worker_productivity' => $workerProductivity,
                'online_workers' => $onlineWorkers,
            ],
            'latestProjects' => Project::query()
                ->with('manager:id,name')
                ->latest()
                ->limit(8)
                ->get(),
        ];
    }
}
