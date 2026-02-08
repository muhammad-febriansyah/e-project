<?php

namespace App\Filament\Resources\ProjectResource\Widgets;

use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;

class ProjectFinancialSummary extends BaseWidget
{
    public ?Model $record = null;

    /**
     * Hanya admin yang bisa melihat widget ringkasan keuangan
     */
    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getStats(): array
    {
        // Double check: jika bukan admin, return array kosong
        if (!auth()->user()?->isAdmin()) {
            return [];
        }

        /** @var Project $project */
        $project = $this->record;

        return [
            Stat::make('Nilai Kontrak', 'Rp ' . number_format($project->total_value, 0, ',', '.'))
                ->description('Total nilai kontrak proyek')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('primary'),

            Stat::make('Total Pendapatan', 'Rp ' . number_format($project->total_revenue, 0, ',', '.'))
                ->description('Dari pembayaran yang sudah diterima')
                ->descriptionIcon('heroicon-o-arrow-trending-up')
                ->color('success'),

            Stat::make('Total Pengeluaran', 'Rp ' . number_format($project->total_expenses, 0, ',', '.'))
                ->description('Dari pengeluaran yang disetujui')
                ->descriptionIcon('heroicon-o-arrow-trending-down')
                ->color('danger'),

            Stat::make('Laba Kotor', 'Rp ' . number_format($project->gross_profit, 0, ',', '.'))
                ->description('Pendapatan - Pengeluaran')
                ->descriptionIcon($project->gross_profit >= 0 ? 'heroicon-o-arrow-up' : 'heroicon-o-arrow-down')
                ->color($project->gross_profit >= 0 ? 'success' : 'danger'),

            Stat::make('Margin Laba', number_format($project->profit_margin, 2) . '%')
                ->description('Persentase keuntungan')
                ->descriptionIcon($project->profit_margin >= 0 ? 'heroicon-o-chart-bar' : 'heroicon-o-chart-bar')
                ->color($project->profit_margin >= 0 ? 'success' : 'danger'),

            Stat::make('Termin Pembayaran', $project->paymentTerms()->where('status', 'paid')->count() . ' / ' . $project->paymentTerms()->count())
                ->description('Termin yang sudah terbayar')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('info'),
        ];
    }
}

