<?php

namespace App\Filament\Exports;

use App\Models\Income;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class IncomeExporter extends Exporter
{
    protected static ?string $model = Income::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('project.project_name')
                ->label('Proyek'),
            ExportColumn::make('project.project_code')
                ->label('Kode Proyek'),
            ExportColumn::make('item_name')
                ->label('Nama Item'),
            ExportColumn::make('description')
                ->label('Deskripsi'),
            ExportColumn::make('income_source')
                ->label('Sumber Pemasukan'),
            ExportColumn::make('quantity')
                ->label('Kuantitas'),
            ExportColumn::make('unit')
                ->label('Satuan'),
            ExportColumn::make('unit_price')
                ->label('Harga Satuan'),
            ExportColumn::make('amount')
                ->label('Total'),
            ExportColumn::make('income_date')
                ->label('Tanggal Pemasukan'),
            ExportColumn::make('payment_method')
                ->label('Metode Pembayaran')
                ->formatStateUsing(fn (?string $state) => match ($state) {
                    'cash' => 'Tunai',
                    'transfer' => 'Transfer',
                    'check' => 'Cek',
                    'credit' => 'Kredit',
                    default => '-',
                }),
            ExportColumn::make('status')
                ->label('Status')
                ->formatStateUsing(fn (?string $state) => match ($state) {
                    'pending' => 'Pending',
                    'received' => 'Diterima',
                    default => '-',
                }),
            ExportColumn::make('notes')
                ->label('Catatan'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Export pemasukan selesai! ' . Number::format($export->successful_rows) . ' data berhasil di-export.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' data gagal di-export.';
        }

        return $body;
    }
}
