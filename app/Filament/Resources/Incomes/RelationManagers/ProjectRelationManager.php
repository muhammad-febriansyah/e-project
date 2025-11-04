<?php

namespace App\Filament\Resources\Incomes\RelationManagers;

use App\Filament\Resources\ProjectResource;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ProjectRelationManager extends RelationManager
{
    protected static string $relationship = 'project';

    protected static ?string $title = 'Proyek Terkait';

    protected static ?string $modelLabel = 'Proyek';

    protected function canCreate(): bool { return false; }
    protected function canDelete(Model $record): bool { return false; }
    protected function canEdit(Model $record): bool { return true; }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('project_name')
            ->columns([
                TextColumn::make('project_code')
                    ->label('Kode')
                    ->badge()
                    ->color('info'),
                TextColumn::make('project_name')
                    ->label('Nama Proyek')
                    ->wrap()
                    ->sortable(),
                TextColumn::make('client_name')
                    ->label('Klien')
                    ->wrap(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn(?string $state): string => match ($state) {
                        'draft' => 'Draf',
                        'active' => 'Aktif',
                        'on_hold' => 'Ditunda',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => '-'
                    })
                    ->color(fn(?string $state): string => match ($state) {
                        'active' => 'success',
                        'completed' => 'primary',
                        'on_hold' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray'
                    }),
                TextColumn::make('total_value')
                    ->label('Nilai Kontrak')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
            ])
            ->recordUrl(fn($record) => ProjectResource::getUrl('view', ['record' => $record]))
            ->emptyStateHeading('Belum ada proyek terkait')
            ->recordActions([
                ViewAction::make()
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->url(fn($record) => ProjectResource::getUrl('view', ['record' => $record])),
                EditAction::make()
                    ->label('Ubah')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn($record) => ProjectResource::getUrl('edit', ['record' => $record])),
            ])
            ->heading('Informasi Proyek');
    }
}
