<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectRevenueChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = [
        'sm' => 12,
        'md' => 6,
        'xl' => 6,
    ];

    protected float $totalRevenue = 0;

    public function getHeading(): ?string
    {
        return 'Total Pendapatan per Proyek';
    }

    protected function getData(): array
    {
        $projects = Project::query()
            ->where('status', '!=', 'draft')
            ->orderBy('project_code')
            ->take(10)
            ->get();

        $labels = [];
        $revenueData = [];
        $this->totalRevenue = 0;

        foreach ($projects as $project) {
            $labels[] = $project->project_code;
            // Use Project model's total_revenue attribute for accurate calculation
            $revenue = (float) $project->total_revenue;

            $revenueData[] = $revenue;
            $this->totalRevenue += $revenue;
        }

        $this->description = 'Total pendapatan: Rp ' . number_format($this->totalRevenue, 0, ',', '.');

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan',
                    'data' => $revenueData,
                    'borderColor' => 'rgba(37, 99, 235, 1)',
                    'backgroundColor' => 'rgba(37, 99, 235, 0.15)',
                    'pointBorderColor' => '#ffffff',
                    'pointBackgroundColor' => 'rgba(37, 99, 235, 1)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'callback' => 'function(value) { return "Rp " + value.toLocaleString("id-ID"); }',
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => 'function(context) { return "Pendapatan: Rp " + context.parsed.y.toLocaleString("id-ID"); }',
                    ],
                ],
            ],
        ];
    }
}
