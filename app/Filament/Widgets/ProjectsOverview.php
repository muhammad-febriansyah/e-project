<?php

namespace App\Filament\Widgets;

use App\Models\Expense;
use App\Models\Income;
use App\Models\OfficeExpense;
use App\Models\OfficeIncome;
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
        $user = auth()->user();
        $isAdmin = $user->isAdmin();

        $totalProjects = Project::count();
        $activeProjects = Project::where('status', 'active')->count();
        $completedProjects = Project::where('status', 'completed')->count();

        // Base stats for all users
        $stats = [
            Stat::make('Total Proyek', $totalProjects)
                ->description($activeProjects . ' Aktif · ' . $completedProjects . ' Selesai')
                ->descriptionIcon('heroicon-o-briefcase')
                ->color('primary'),
        ];

        // Admin-only financial stats
        if ($isAdmin) {
            $totalContractValue = Project::sum('total_value');

            // Use Project model attributes for accurate calculation
            $projects = Project::all();
            $totalRevenue = $projects->sum('total_revenue');
            $totalExpenses = $projects->sum('total_expenses');
            $totalProfit = $totalRevenue - $totalExpenses;

            $stats[] = Stat::make('Nilai Kontrak', 'Rp ' . number_format($totalContractValue, 0, ',', '.'))
                ->description('Total nilai semua kontrak')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('primary');

            $stats[] = Stat::make('Total Pendapatan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Semua pemasukan dari proyek')
                ->descriptionIcon('heroicon-o-arrow-trending-up')
                ->color('success');

            $stats[] = Stat::make('Total Pengeluaran', 'Rp ' . number_format($totalExpenses, 0, ',', '.'))
                ->description('Pengeluaran disetujui')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('warning');

            $stats[] = Stat::make('Total Laba Kotor', 'Rp ' . number_format($totalProfit, 0, ',', '.'))
                ->description($totalRevenue > 0 ? 'Margin: ' . number_format(($totalProfit / $totalRevenue) * 100, 2) . '%' : 'Belum ada pendapatan')
                ->descriptionIcon($totalProfit >= 0 ? 'heroicon-o-chart-bar' : 'heroicon-o-arrow-down')
                ->color($totalProfit >= 0 ? 'success' : 'danger');
        } else {
            // Karyawan sees their own Kas stats
            $myPemasukan = OfficeIncome::where('created_by', $user->id)->sum('amount');
            $myPengeluaran = OfficeExpense::where('created_by', $user->id)->sum('amount');
            $myPemasukanCount = OfficeIncome::where('created_by', $user->id)->count();
            $myPengeluaranCount = OfficeExpense::where('created_by', $user->id)->count();

            $stats[] = Stat::make('Pemasukan Kantor Saya', 'Rp ' . number_format($myPemasukan, 0, ',', '.'))
                ->description($myPemasukanCount . ' transaksi')
                ->descriptionIcon('heroicon-o-arrow-down-circle')
                ->color('success');

            $stats[] = Stat::make('Pengeluaran Kantor Saya', 'Rp ' . number_format($myPengeluaran, 0, ',', '.'))
                ->description($myPengeluaranCount . ' transaksi')
                ->descriptionIcon('heroicon-o-arrow-up-circle')
                ->color('danger');

            $saldo = $myPemasukan - $myPengeluaran;
            $stats[] = Stat::make('Saldo Kas Saya', 'Rp ' . number_format($saldo, 0, ',', '.'))
                ->description($saldo >= 0 ? 'Positif' : 'Negatif')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color($saldo >= 0 ? 'success' : 'danger');
        }

        return $stats;
    }
}
