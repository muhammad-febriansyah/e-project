<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\ChartWidget;

class ProjectProfitChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = [
        'sm' => 12,
        'md' => 12,
        'xl' => 8,
    ];

    protected float $totalProfit = 0;
    protected ?float $averageMargin = null;

    public function getHeading(): ?string
    {
        return 'Perbandingan Laba Rugi Proyek';
    }

    protected function getData(): array
    {
        $projects = Project::with(['paymentTerms', 'expenses'])
            ->where('status', '!=', 'draft')
            ->orderBy('project_code')
            ->take(10)
            ->get();

        $labels = [];
        $profitData = [];
        $revenueData = [];
        $expenseData = [];
        $this->totalProfit = 0;
        $totalRevenue = 0;

        foreach ($projects as $project) {
            $labels[] = $project->project_code;

            $revenue = (float) $project->paymentTerms()
                ->where('status', 'paid')
                ->sum('amount');

            $expense = (float) $project->expenses()
                ->whereIn('status', ['approved', 'paid'])
                ->sum('amount');

            $profit = $revenue - $expense;

            $profitData[] = $profit;
            $revenueData[] = $revenue;
            $expenseData[] = $expense;
            $this->totalProfit += $profit;
            $totalRevenue += $revenue;
        }

        $this->averageMargin = $totalRevenue > 0 ? ($this->totalProfit / $totalRevenue) * 100 : null;
        $marginText = $this->averageMargin !== null
            ? 'Margin rata-rata: ' . number_format($this->averageMargin, 2, ',', '.') . '%'
            : 'Belum ada data margin';

        $this->description = 'Total laba kotor: Rp ' . number_format($this->totalProfit, 0, ',', '.') . ' · ' . $marginText;

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan',
                    'data' => $revenueData,
                    'borderColor' => 'rgba(37, 99, 235, 1)',
                    'backgroundColor' => 'rgba(37, 99, 235, 0.15)',
                    'fill' => false,
                    'tension' => 0.35,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => 'rgba(37, 99, 235, 1)',
                    'pointBorderColor' => '#ffffff',
                ],
                [
                    'label' => 'Pengeluaran',
                    'data' => $expenseData,
                    'borderColor' => 'rgba(249, 115, 22, 1)',
                    'backgroundColor' => 'rgba(249, 115, 22, 0.18)',
                    'fill' => false,
                    'tension' => 0.35,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => 'rgba(249, 115, 22, 1)',
                    'pointBorderColor' => '#ffffff',
                ],
                [
                    'type' => 'line',
                    'label' => 'Laba / Rugi',
                    'data' => $profitData,
                    'borderColor' => 'rgba(16, 185, 129, 1)',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.25)',
                    'borderWidth' => 2,
                    'tension' => 0.35,
                    'fill' => false,
                    'pointRadius' => 4,
                    'pointHoverRadius' => 6,
                    'pointBackgroundColor' => 'rgba(16, 185, 129, 1)',
                    'pointBorderColor' => '#ffffff',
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
                'x' => [
                    'ticks' => [
                        'autoSkip' => false,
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
                        'label' => 'function(context) {
                            const value = context.parsed.y ?? context.parsed;
                            return (context.dataset.label || "") + ": Rp " + Number(value ?? 0).toLocaleString("id-ID");
                        }',
                    ],
                ],
            ],
        ];
    }
}
