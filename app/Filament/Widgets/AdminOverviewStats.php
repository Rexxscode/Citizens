<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use App\Models\ResourceItem;
use App\Models\Task;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminOverviewStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $activeProjects = Project::query()
            ->whereIn('status', ['planning', 'in_progress', 'delayed'])
            ->count();

        $completedProjects = Project::query()->where('status', 'completed')->count();
        $criticalTasks = Task::query()->where('priority', 'critical')->where('status', '!=', 'completed')->count();
        $activeWorkers = User::query()->role('worker')->where('is_active', true)->count();
        $resourceStock = ResourceItem::query()->sum('global_stock');
        $reservedStock = ResourceItem::query()->sum('reserved_stock');

        return [
            Stat::make('Active Projects', number_format($activeProjects))
                ->description(number_format($completedProjects).' completed projects')
                ->descriptionIcon('heroicon-m-rocket-launch')
                ->color('success'),
            Stat::make('Critical Tasks', number_format($criticalTasks))
                ->description('Need immediate supervision')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($criticalTasks > 0 ? 'danger' : 'success'),
            Stat::make('Online Workers', number_format($activeWorkers))
                ->description('Workers marked active on platform')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
            Stat::make('Global Resource Stock', number_format($resourceStock))
                ->description(number_format($reservedStock).' currently reserved')
                ->descriptionIcon('heroicon-m-cube')
                ->color('warning'),
        ];
    }
}
