<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\MonthlyExpenseChart;
use App\Filament\Widgets\ProjectExpenseChart;
use App\Filament\Widgets\ProjectProfitChart;
use App\Filament\Widgets\ProjectRevenueChart;
use App\Filament\Widgets\ProjectStatusChart;
use App\Filament\Widgets\ProjectsOverview;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationLabel = 'Beranda';

    protected static ?string $title = 'Beranda';

    public function getColumns(): int | array
    {
        return [
            'sm' => 1,
            'md' => 12,
            'xl' => 12,
        ];
    }

    public function getHeading(): string
    {
        return 'Beranda';
    }

    public function getWidgets(): array
    {
        $user = auth()->user();
        
        // Base widgets for all users
        $widgets = [
            ProjectsOverview::class,
        ];

        // Admin gets all financial widgets
        if ($user->isAdmin()) {
            $widgets = array_merge($widgets, [
                ProjectRevenueChart::class,
                ProjectExpenseChart::class,
                ProjectProfitChart::class,
                ProjectStatusChart::class,
                MonthlyExpenseChart::class,
            ]);
        } else {
            // Karyawan gets limited widgets (no financial data)
            $widgets = array_merge($widgets, [
                ProjectStatusChart::class,
            ]);
        }

        return $widgets;
    }
}
