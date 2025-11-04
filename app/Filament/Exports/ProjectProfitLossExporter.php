<?php

namespace App\Filament\Exports;

use App\Models\ProjectProfitLoss;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class ProjectProfitLossExporter extends Exporter
{
    protected static ?string $model = ProjectProfitLoss::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('project.project_code')
                ->label('Kode Proyek'),
            ExportColumn::make('project.project_name')
                ->label('Nama Proyek'),
            ExportColumn::make('project.client_name')
                ->label('Nama Klien'),
            ExportColumn::make('project.status')
                ->label('Status Proyek')
                ->formatStateUsing(fn (?string $state) => match ($state) {
                    'draft' => 'Draf',
                    'active' => 'Aktif',
                    'on_hold' => 'Ditunda',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    default => '-',
                }),
            ExportColumn::make('total_revenue')
                ->label('Total Pendapatan'),
            ExportColumn::make('total_expenses')
                ->label('Total Pengeluaran'),
            ExportColumn::make('gross_profit')
                ->label('Laba Kotor'),
            ExportColumn::make('profit_margin')
                ->label('Margin Laba (%)'),
            ExportColumn::make('profit_status')
                ->label('Status Laba/Rugi')
                ->state(fn ($record) => $record->gross_profit >= 0 ? 'Untung' : 'Rugi'),
            ExportColumn::make('calculated_at')
                ->label('Tanggal Perhitungan'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Export laporan laba rugi selesai! ' . Number::format($export->successful_rows) . ' data berhasil di-export.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' data gagal di-export.';
        }

        return $body;
    }
}
