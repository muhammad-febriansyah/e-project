<?php

namespace App\Filament\Widgets;

use App\Models\Expense;
use App\Models\Income;
use App\Models\PaymentTerm;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProjectsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $totalProjects = Project::count();
        $activeProjects = Project::where('status', 'active')->count();
        $completedProjects = Project::where('status', 'completed')->count();

        $totalContractValue = Project::sum('total_value');

        $totalRevenue = PaymentTerm::query()
            ->where('status', 'paid')
            ->sum('amount');

        $totalIncome = Income::query()
            ->where('status', 'received')
            ->sum('amount');

        $totalExpenses = Expense::query()
            ->whereIn('status', ['approved', 'paid'])
            ->sum('amount');

        $totalProfit = $totalRevenue - $totalExpenses;

        return [
            Stat::make('Total Proyek', $totalProjects)
                ->description($activeProjects . ' Aktif · ' . $completedProjects . ' Selesai')
                ->descriptionIcon('heroicon-o-briefcase')
                ->color('primary'),

            Stat::make('Nilai Kontrak', 'Rp ' . number_format($totalContractValue, 0, ',', '.'))
                ->description('Total nilai semua kontrak')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('primary'),

            Stat::make('Total Pendapatan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Pembayaran termin terverifikasi')
                ->descriptionIcon('heroicon-o-arrow-trending-up')
                ->color('success'),

            Stat::make('Total Pemasukan', 'Rp ' . number_format($totalIncome, 0, ',', '.'))
                ->description('Pemasukan yang sudah diterima')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success'),

            Stat::make('Total Pengeluaran', 'Rp ' . number_format($totalExpenses, 0, ',', '.'))
                ->description('Pengeluaran disetujui / terbayar')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('warning'),

            Stat::make('Total Laba Kotor', 'Rp ' . number_format($totalProfit, 0, ',', '.'))
                ->description($totalRevenue > 0 ? 'Margin: ' . number_format(($totalProfit / $totalRevenue) * 100, 2) . '%' : 'Belum ada pendapatan')
                ->descriptionIcon($totalProfit >= 0 ? 'heroicon-o-chart-bar' : 'heroicon-o-arrow-down')
                ->color($totalProfit >= 0 ? 'success' : 'danger'),
        ];
    }
}
