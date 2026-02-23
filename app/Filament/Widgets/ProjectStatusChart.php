<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectStatusChart extends ChartWidget
{
    protected static ?string $heading = 'Project Status Distribution';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $statusCount = Project::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusOrder = ['planning', 'in_progress', 'completed', 'delayed'];
        $labels = ['Planning', 'In Progress', 'Completed', 'Delayed'];
        $data = collect($statusOrder)
            ->map(fn (string $status): int => (int) ($statusCount[$status] ?? 0))
            ->all();

        return [
            'datasets' => [
                [
                    'label' => 'Projects',
                    'data' => $data,
                    'backgroundColor' => [
                        'rgba(56, 189, 248, 0.75)',
                        'rgba(16, 185, 129, 0.75)',
                        'rgba(34, 197, 94, 0.75)',
                        'rgba(244, 63, 94, 0.75)',
                    ],
                    'borderColor' => 'rgba(15, 23, 42, 1)',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
