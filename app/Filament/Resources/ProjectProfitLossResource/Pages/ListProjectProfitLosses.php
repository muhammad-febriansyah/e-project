<?php

namespace App\Filament\Resources\ProjectProfitLossResource\Pages;

use App\Filament\Resources\ProjectProfitLossResource;
use App\Exports\ProjectProfitLossExport;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ListProjectProfitLosses extends ListRecords
{
    protected static string $resource = ProjectProfitLossResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export_excel')
                ->label('Export Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(function () {
                    $query = $this->getFilteredTableQuery();
                    return Excel::download(
                        new ProjectProfitLossExport($query),
                        'laporan-laba-rugi-' . now()->format('Y-m-d') . '.xlsx'
                    );
                }),
            Actions\Action::make('export_pdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    $query = $this->getFilteredTableQuery();
                    $data = $query->with('project')->get();
                    $pdf = Pdf::loadView('exports.profit-loss-pdf', ['data' => $data])
                        ->setPaper('a4', 'landscape');
                    return response()->streamDownload(function () use ($pdf) {
                        echo $pdf->output();
                    }, 'laporan-laba-rugi-' . now()->format('Y-m-d') . '.pdf');
                }),
        ];
    }
}
