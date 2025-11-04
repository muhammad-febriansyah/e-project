<?php

namespace App\Exports;

use App\Models\ProjectProfitLoss;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProjectProfitLossesExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return ProjectProfitLoss::with('project')->get();
    }

    public function headings(): array
    {
        return [
            'Kode Proyek',
            'Nama Proyek',
            'Nama Klien',
            'Status Proyek',
            'Total Pendapatan',
            'Total Pengeluaran',
            'Laba Kotor',
            'Margin Laba (%)',
            'Status Laba/Rugi',
            'Tanggal Perhitungan',
        ];
    }

    public function map($profitLoss): array
    {
        return [
            $profitLoss->project->project_code ?? '-',
            $profitLoss->project->project_name ?? '-',
            $profitLoss->project->client_name ?? '-',
            match ($profitLoss->project->status ?? null) {
                'draft' => 'Draf',
                'active' => 'Aktif',
                'on_hold' => 'Ditunda',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
                default => '-',
            },
            $profitLoss->total_revenue,
            $profitLoss->total_expenses,
            $profitLoss->gross_profit,
            $profitLoss->profit_margin,
            $profitLoss->gross_profit >= 0 ? 'Untung' : 'Rugi',
            $profitLoss->calculated_at?->format('d/m/Y H:i'),
        ];
    }
}
