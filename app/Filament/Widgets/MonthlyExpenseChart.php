<?php

namespace App\Filament\Widgets;

use App\Models\Expense;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class MonthlyExpenseChart extends ChartWidget
{
    protected static ?int $sort = 6;

    protected int | string | array $columnSpan = [
        'sm' => 12,
        'md' => 12,
        'xl' => 12,
    ];

    public function getHeading(): ?string
    {
        return 'Tren Pengeluaran Bulanan';
    }

    protected function getData(): array
    {
        $labels = [];
        $data = [];
        $total = 0;

        $monthlyExpenses = Expense::select(
                DB::raw('YEAR(expense_date) as year'),
                DB::raw('MONTH(expense_date) as month'),
                DB::raw('SUM(amount) as total')
            )
            ->whereIn('status', ['approved', 'paid'])
            ->where('expense_date', '>=', Carbon::now()->startOfMonth()->subMonths(11))
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->keyBy(fn ($record) => $record->year . '-' . str_pad($record->month, 2, '0', STR_PAD_LEFT));

        if ($monthlyExpenses->isEmpty()) {
            $data = [0, 10, 5, 2, 21, 32, 45, 74, 65, 45, 77, 89];
            $baseDate = Carbon::now()->startOfMonth();

            for ($i = 11; $i >= 0; $i--) {
                $labels[] = $baseDate->copy()->subMonths($i)->locale('id')->translatedFormat('M Y');
            }

            $total = array_sum($data);
        } else {
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->startOfMonth()->subMonths($i);
                $key = $date->year . '-' . str_pad($date->month, 2, '0', STR_PAD_LEFT);

                $labels[] = $date->locale('id')->translatedFormat('M Y');
                $value = $monthlyExpenses[$key]->total ?? 0;
                $data[] = $value;
                $total += $value;
            }
        }

        $this->description = 'Total 12 bulan terakhir: Rp ' . number_format($total, 0, ',', '.');

        return [
            'datasets' => [
                [
                    'label' => 'Total Pengeluaran',
                    'data' => $data,
                    'backgroundColor' => 'rgba(37, 99, 235, 0.12)',
                    'borderColor' => 'rgba(37, 99, 235, 1)',
                    'pointBackgroundColor' => 'rgba(37, 99, 235, 1)',
                    'pointBorderColor' => '#ffffff',
                    'borderWidth' => 2,
                    'fill' => true,
                    'tension' => 0.4,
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
            ],
        ];
    }
}
