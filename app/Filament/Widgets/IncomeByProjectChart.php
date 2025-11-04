<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;

class IncomeByProjectChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = [
        'sm' => 12,
        'md' => 6,
        'xl' => 6,
    ];

    protected float $totalIncome = 0;

    public function getHeading(): ?string
    {
        return 'Total Pemasukan per Proyek';
    }

    protected function getData(): array
    {
        $projects = Project::query()
            ->where('status', '!=', 'draft')
            ->has('incomes')
            ->orderBy('project_code')
            ->take(10)
            ->get();

        $labels = [];
        $incomeData = [];
        $this->totalIncome = 0;

        foreach ($projects as $project) {
            $labels[] = $project->project_code;
            $income = (float) $project->incomes()
                ->where('status', 'received')
                ->sum('amount');

            $incomeData[] = $income;
            $this->totalIncome += $income;
        }

        $this->description = 'Total pemasukan: Rp ' . number_format($this->totalIncome, 0, ',', '.');

        return [
            'datasets' => [
                [
                    'label' => 'Pemasukan',
                    'data' => $incomeData,
                    'backgroundColor' => [
                        'rgba(16, 185, 129, 0.8)',
                        'rgba(59, 130, 246, 0.8)',
                        'rgba(251, 146, 60, 0.8)',
                        'rgba(139, 92, 246, 0.8)',
                        'rgba(236, 72, 153, 0.8)',
                        'rgba(34, 197, 94, 0.8)',
                        'rgba(249, 115, 22, 0.8)',
                        'rgba(168, 85, 247, 0.8)',
                        'rgba(244, 63, 94, 0.8)',
                        'rgba(14, 165, 233, 0.8)',
                    ],
                    'borderColor' => [
                        'rgba(16, 185, 129, 1)',
                        'rgba(59, 130, 246, 1)',
                        'rgba(251, 146, 60, 1)',
                        'rgba(139, 92, 246, 1)',
                        'rgba(236, 72, 153, 1)',
                        'rgba(34, 197, 94, 1)',
                        'rgba(249, 115, 22, 1)',
                        'rgba(168, 85, 247, 1)',
                        'rgba(244, 63, 94, 1)',
                        'rgba(14, 165, 233, 1)',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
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
                        'label' => 'function(context) { return "Pemasukan: Rp " + context.parsed.y.toLocaleString("id-ID"); }',
                    ],
                ],
            ],
        ];
    }
}
