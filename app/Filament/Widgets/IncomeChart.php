<?php

namespace App\Filament\Widgets;

use App\Models\Income;
use Filament\Widgets\ChartWidget;

class IncomeChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = [
        'sm' => 12,
        'md' => 6,
        'xl' => 6,
    ];

    protected float $totalIncome = 0;

    public function getHeading(): ?string
    {
        return 'Total Pemasukan per Bulan';
    }

    protected function getData(): array
    {
        $currentYear = now()->year;
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        $labels = [];
        $incomeData = [];
        $this->totalIncome = 0;

        foreach ($months as $monthNum => $monthName) {
            $labels[] = $monthName;
            $income = (float) Income::query()
                ->whereYear('income_date', $currentYear)
                ->whereMonth('income_date', $monthNum)
                ->where('status', 'received')
                ->sum('amount');

            $incomeData[] = $income;
            $this->totalIncome += $income;
        }

        $this->description = 'Total pemasukan ' . $currentYear . ': Rp ' . number_format($this->totalIncome, 0, ',', '.');

        return [
            'datasets' => [
                [
                    'label' => 'Pemasukan',
                    'data' => $incomeData,
                    'borderColor' => 'rgba(16, 185, 129, 1)',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.15)',
                    'pointBorderColor' => '#ffffff',
                    'pointBackgroundColor' => 'rgba(16, 185, 129, 1)',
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
                        'label' => 'function(context) { return "Pemasukan: Rp " + context.parsed.y.toLocaleString("id-ID"); }',
                    ],
                ],
            ],
        ];
    }
}
