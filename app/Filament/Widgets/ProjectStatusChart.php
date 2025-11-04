<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectStatusChart extends ChartWidget
{
    protected static ?int $sort = 5;

    protected ?string $heading = 'Status Proyek';

    protected int | string | array $columnSpan = [
        'sm' => 12,
        'md' => 6,
        'xl' => 4,
    ];

    protected int $totalProjects = 0;

    protected function getData(): array
    {
        $statusCount = [
            'draft' => Project::where('status', 'draft')->count(),
            'active' => Project::where('status', 'active')->count(),
            'on_hold' => Project::where('status', 'on_hold')->count(),
            'completed' => Project::where('status', 'completed')->count(),
            'cancelled' => Project::where('status', 'cancelled')->count(),
        ];

        $statusCollection = collect($statusCount);

        $this->totalProjects = $statusCollection->sum();
        $activeProjects = $statusCollection->get('active', 0);
        $this->description = 'Total Proyek: ' . number_format($this->totalProjects) . " (Aktif: {$activeProjects})";

        $labels = $statusCollection->keys()->map(fn ($status) => match ($status) {
            'draft' => 'Draf',
            'active' => 'Aktif',
            'on_hold' => 'Ditunda',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($status),
        })->values()->toArray();

        $colorMap = [
            'draft' => ['fill' => 'rgba(156, 163, 175, 0.8)', 'border' => 'rgba(156, 163, 175, 1)'],
            'active' => ['fill' => 'rgba(34, 197, 94, 0.8)', 'border' => 'rgba(34, 197, 94, 1)'],
            'on_hold' => ['fill' => 'rgba(251, 191, 36, 0.8)', 'border' => 'rgba(251, 191, 36, 1)'],
            'completed' => ['fill' => 'rgba(59, 130, 246, 0.8)', 'border' => 'rgba(59, 130, 246, 1)'],
            'cancelled' => ['fill' => 'rgba(239, 68, 68, 0.8)', 'border' => 'rgba(239, 68, 68, 1)'],
        ];

        $backgroundColors = [];
        $borderColors = [];

        foreach ($statusCollection->keys() as $status) {
            $backgroundColors[] = $colorMap[$status]['fill'] ?? 'rgba(107, 114, 128, 0.8)';
            $borderColors[] = $colorMap[$status]['border'] ?? 'rgba(107, 114, 128, 1)';
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Proyek',
                    'data' => $statusCollection->values()->toArray(),
                    'backgroundColor' => $backgroundColors,
                    'borderColor' => $borderColors,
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

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
