<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectExpenseChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = [
        'sm' => 12,
        'md' => 6,
        'xl' => 6,
    ];

    protected float $totalExpense = 0;

    public function getHeading(): ?string
    {
        return 'Total Pengeluaran per Proyek';
    }

    protected function getData(): array
    {
        $projects = Project::query()
            ->where('status', '!=', 'draft')
            ->orderBy('project_code')
            ->take(10)
            ->get();

        $labels = [];
        $expenseData = [];
        $this->totalExpense = 0;

        foreach ($projects as $project) {
            $labels[] = $project->project_code;
            $expense = (float) $project->expenses()
                ->whereIn('status', ['approved', 'paid'])
                ->sum('amount');

            $expenseData[] = $expense;
            $this->totalExpense += $expense;

        }

        $this->description = 'Total pengeluaran: Rp ' . number_format($this->totalExpense, 0, ',', '.');

        return [
            'datasets' => [
                [
                    'label' => 'Pengeluaran',
                    'data' => $expenseData,
                    'borderColor' => 'rgba(249, 115, 22, 1)',
                    'backgroundColor' => 'rgba(249, 115, 22, 0.18)',
                    'pointBorderColor' => '#ffffff',
                    'pointBackgroundColor' => 'rgba(249, 115, 22, 1)',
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
                        'label' => 'function(context) { return "Pengeluaran: Rp " + context.parsed.y.toLocaleString("id-ID"); }',
                    ],
                ],
            ],
        ];
    }
}
