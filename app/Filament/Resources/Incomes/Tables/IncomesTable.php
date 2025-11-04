<?php

namespace App\Filament\Resources\Incomes\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\IncomesExport;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Project;

class IncomesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('No')->rowIndex(),
                TextColumn::make('project.project_code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('project.project_name')
                    ->label('Proyek')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('project.client_name')
                    ->label('Klien')
                    ->searchable(),
                TextColumn::make('project.bidang')
                    ->label('Bidang')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('project.total_value')
                    ->label('Nilai Kontrak')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('project.status')
                    ->label('Status')
                    ->formatStateUsing(fn(?string $state) => match ($state) {
                        'draft' => 'Draf',
                        'active' => 'Aktif',
                        'on_hold' => 'Ditunda',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => '-',
                    })
                    ->badge()
                    ->sortable(),
                TextColumn::make('project.start_date')
                    ->label('Mulai')
                    ->date()
                    ->sortable(),
                TextColumn::make('project.end_date')
                    ->label('Selesai')
                    ->date()
                    ->sortable(),
                TextColumn::make('project.created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->recordActions([
                ViewAction::make()
                    ->color('info'),
                EditAction::make()
                    ->color('warning'),
                DeleteAction::make()
                    ->color('danger'),
            ])
            ->headerActions([
                // Action::make('export')
                //     ->label('Export Excel')
                //     ->icon('heroicon-o-arrow-down-tray')
                //     ->color('success')
                //     ->action(function () {
                //         $filename = 'pemasukan-' . now()->format('Y-m-d-His') . '.xlsx';

                //         \Filament\Notifications\Notification::make()
                //             ->title('Export berhasil!')
                //             ->body('File pemasukan telah didownload.')
                //             ->success()
                //             ->send();

                //         return Excel::download(new IncomesExport, $filename);
                //     }),
                // Action::make('export_pdf')
                //     ->label('Export PDF')
                //     ->icon('heroicon-o-document-text')
                //     ->color('danger')
                //     ->action(function (Action $action) {
                //         $livewire = $action->getLivewire();

                //         $projectFilter = $livewire->getTableFilterState('project_id');
                //         $projectId = $projectFilter['value'] ?? null;

                //         if (! $projectId) {
                //             \Filament\Notifications\Notification::make()
                //                 ->title('Pilih Proyek Terlebih Dahulu')
                //                 ->body('Gunakan filter "Proyek" sebelum mengekspor PDF pemasukan.')
                //                 ->warning()
                //                 ->send();

                //             return null;
                //         }

                //         $project = Project::find($projectId);

                //         if (! $project) {
                //             \Filament\Notifications\Notification::make()
                //                 ->title('Proyek tidak ditemukan')
                //                 ->body('Data proyek tidak tersedia.')
                //                 ->danger()
                //                 ->send();

                //             return null;
                //         }

                //         $typeFilter = $livewire->getTableFilterState('type');
                //         $type = $typeFilter['value'] ?? null;

                //         $incomesQuery = $project->incomes();

                //         if ($type) {
                //             $incomesQuery->where('type', $type);
                //         }

                //         $incomes = $incomesQuery->orderBy('income_date')->get();

                //         \Filament\Notifications\Notification::make()
                //             ->title('Export berhasil!')
                //             ->body('File pemasukan PDF sedang diunduh.')
                //             ->success()
                //             ->send();

                //         $pdf = Pdf::loadView('pdf.incomes', [
                //             'project' => $project,
                //             'incomes' => $incomes,
                //             'filterType' => $type ?? 'all',
                //             'date' => now()->format('d F Y'),
                //         ]);

                //         $filename = 'Pemasukan_' . str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $project->project_code) . '_' . date('Y-m-d') . '.pdf';
                //         return response()->streamDownload(function () use ($pdf) {
                //             echo $pdf->output();
                //         }, $filename, ['Content-Type' => 'application/pdf']);
                //     }),
            ])
            ->filters([
                SelectFilter::make('project_status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draf',
                        'active' => 'Aktif',
                        'on_hold' => 'Ditunda',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->query(fn(Builder $query, array $data) =>
                        $query->when(
                            $data['value'] ?? null,
                            fn(Builder $query, $value) => $query->whereHas('project',
                                fn(Builder $q) => $q->where('status', $value)
                            )
                        )
                    ),
                Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('start_from')
                            ->label('Mulai dari')
                            ->native(false),
                        Forms\Components\DatePicker::make('start_until')
                            ->label('Sampai dengan')
                            ->native(false),
                    ])
                    ->query(fn(Builder $query, array $data): Builder =>
                        $query
                            ->when(
                                $data['start_from'] ?? null,
                                fn(Builder $query, $date): Builder => $query->whereHas('project',
                                    fn(Builder $q) => $q->whereDate('start_date', '>=', $date)
                                ),
                            )
                            ->when(
                                $data['start_until'] ?? null,
                                fn(Builder $query, $date): Builder => $query->whereHas('project',
                                    fn(Builder $q) => $q->whereDate('start_date', '<=', $date)
                                ),
                            )
                    ),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('income_date', 'desc');
    }
}
