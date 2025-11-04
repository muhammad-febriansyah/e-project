<?php

namespace App\Filament\Widgets;

use App\Models\Income;
use App\Models\Expense;
use Filament\Widgets\ChartWidget;

class IncomeVsExpenseChart extends ChartWidget
{
    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    public function getHeading(): ?string
    {
        return 'Perbandingan Pemasukan vs Pengeluaran per Bulan';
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
        $expenseData = [];
        $profitData = [];
        $totalIncome = 0;
        $totalExpense = 0;

        foreach ($months as $monthNum => $monthName) {
            $labels[] = $monthName;

            $income = (float) Income::query()
                ->whereYear('income_date', $currentYear)
                ->whereMonth('income_date', $monthNum)
                ->where('status', 'received')
                ->sum('amount');

            $expense = (float) Expense::query()
                ->whereYear('expense_date', $currentYear)
                ->whereMonth('expense_date', $monthNum)
                ->whereIn('status', ['approved', 'paid'])
                ->sum('amount');

            $incomeData[] = $income;
            $expenseData[] = $expense;
            $profitData[] = $income - $expense;

            $totalIncome += $income;
            $totalExpense += $expense;
        }

        $totalProfit = $totalIncome - $totalExpense;
        $this->description = 'Total ' . $currentYear . ' - Pemasukan: Rp ' . number_format($totalIncome, 0, ',', '.') .
                           ' | Pengeluaran: Rp ' . number_format($totalExpense, 0, ',', '.') .
                           ' | Laba: Rp ' . number_format($totalProfit, 0, ',', '.');

        return [
            'datasets' => [
                [
                    'label' => 'Pemasukan',
                    'data' => $incomeData,
                    'borderColor' => 'rgba(16, 185, 129, 1)',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Pengeluaran',
                    'data' => $expenseData,
                    'borderColor' => 'rgba(239, 68, 68, 1)',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Laba/Rugi',
                    'data' => $profitData,
                    'borderColor' => 'rgba(59, 130, 246, 1)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                    'borderDash' => [5, 5],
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
                    'position' => 'top',
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => 'function(context) { return context.dataset.label + ": Rp " + context.parsed.y.toLocaleString("id-ID"); }',
                    ],
                ],
            ],
            'interaction' => [
                'intersect' => false,
                'mode' => 'index',
            ],
        ];
    }
}
