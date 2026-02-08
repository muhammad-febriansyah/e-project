<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectProfitLossResource\Pages;
use App\Models\ProjectProfitLoss;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ProjectProfitLossResource extends Resource
{
    protected static ?string $model = ProjectProfitLoss::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static UnitEnum|string|null $navigationGroup = 'Main Menu';

    protected static ?string $navigationLabel = 'Laporan Laba Rugi';

    protected static ?string $modelLabel = 'Laporan Laba Rugi';

    protected static ?string $pluralModelLabel = 'Laporan Laba Rugi';

    protected static ?int $navigationSort = 30;

    public static function shouldRegisterNavigation(): bool
    {
        // Semua user bisa melihat menu Laba Rugi
        return true;
    }

    public static function canViewAny(): bool
    {
        // Semua user bisa mengakses halaman Laba Rugi
        return true;
    }

    protected static int $globalSearchResultsLimit = 10;

    public static function getGloballySearchableAttributes(): array
    {
        return ['project.project_name', 'project.project_code', 'project.client_name'];
    }

    public static function getGlobalSearchResultDetails($record): array
    {
        $details = [
            'Proyek' => $record->project?->project_name,
        ];

        // Only show financial data to admin
        if (auth()->user()?->isAdmin()) {
            $isProfitable = $record->gross_profit >= 0;
            $details['Pendapatan'] = 'Rp ' . number_format($record->total_revenue, 0, ',', '.');
            $details['Pengeluaran'] = 'Rp ' . number_format($record->total_expenses, 0, ',', '.');
            $details['Laba/Rugi'] = 'Rp ' . number_format($record->gross_profit, 0, ',', '.');
            $details['Status'] = $isProfitable ? 'Untung' : 'Rugi';
        }

        return $details;
    }

    public static function getNavigationBadge(): ?string
    {
        $lossCount = static::getModel()::where('gross_profit', '<', 0)->count();
        return $lossCount > 0 ? (string) $lossCount : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Proyek dengan kerugian';
    }

    public static function canCreate(): bool
    {
        return false; // Disable manual create, data auto-generated
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Laba Rugi Proyek')
                    ->description('Data ini dihasilkan otomatis oleh sistem.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('project_id')
                            ->label('Proyek')
                            ->relationship('project', 'project_name')
                            ->disabled()
                            ->required(),
                        Forms\Components\TextInput::make('total_revenue')
                            ->label('Total Pendapatan')
                            ->numeric()
                            ->minValue(0)
                            ->disabled(),
                        Forms\Components\TextInput::make('total_expenses')
                            ->label('Total Pengeluaran')
                            ->numeric()
                            ->minValue(0)
                            ->disabled(),
                        Forms\Components\TextInput::make('gross_profit')
                            ->label('Laba Kotor')
                            ->numeric()
                            ->minValue(0)
                            ->disabled(),
                        Forms\Components\TextInput::make('profit_margin')
                            ->label('Margin Laba')
                            ->numeric()
                            ->minValue(0)
                            ->disabled()
                            ->suffix('%'),
                        Forms\Components\DateTimePicker::make('calculated_at')
                            ->label('Waktu Perhitungan')
                            ->disabled()
                            ->seconds(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('No')->rowIndex(),
                Tables\Columns\TextColumn::make('project.project_code')
                    ->label('Kode')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('project.project_name')
                    ->label('Nama Proyek')
                    ->sortable()
                    ->searchable()
                    ->wrap()
                    ->limit(50),
                Tables\Columns\TextColumn::make('project.client_name')
                    ->label('Klien')
                    ->sortable()
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('project.status')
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
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        'completed' => 'info',
                        'on_hold' => 'warning',
                        'cancelled' => 'danger',
                        'draft' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('total_revenue')
                    ->label('Pendapatan')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()
                        ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                        ->label('Total'))
                    ->visible(fn() => auth()->user()->isAdmin()),
                Tables\Columns\TextColumn::make('total_expenses')
                    ->label('Pengeluaran')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()
                        ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                        ->label('Total'))
                    ->visible(fn() => auth()->user()->isAdmin()),
                Tables\Columns\TextColumn::make('gross_profit')
                    ->label('Laba Kotor')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->color(fn($state) => $state >= 0 ? 'success' : 'danger')
                    ->weight('bold')
                    ->summarize(Tables\Columns\Summarizers\Sum::make()
                        ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                        ->label('Total'))
                    ->visible(fn() => auth()->user()->isAdmin()),
                Tables\Columns\TextColumn::make('profit_margin')
                    ->label('Margin')
                    ->formatStateUsing(fn(?string $state) => $state !== null ? number_format((float) $state, 2) . '%' : null)
                    ->sortable()
                    ->color(fn($state) => $state >= 0 ? 'success' : 'danger')
                    ->visible(fn() => auth()->user()->isAdmin()),
                Tables\Columns\TextColumn::make('calculated_at')
                    ->label('Dihitung')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Proyek')
                    ->relationship('project', 'project_name')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('project.status')
                    ->label('Status Proyek')
                    ->options([
                        'draft' => 'Draf',
                        'active' => 'Aktif',
                        'on_hold' => 'Ditunda',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
                Tables\Filters\Filter::make('calculated_at')
                    ->label('Tanggal Perhitungan')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('Dari Tanggal')
                            ->native(false),
                        Forms\Components\DatePicker::make('until')
                            ->label('Sampai Tanggal')
                            ->native(false),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn($query, $date) => $query->whereDate('calculated_at', '>=', $date))
                            ->when($data['until'], fn($query, $date) => $query->whereDate('calculated_at', '<=', $date));
                    }),
                Tables\Filters\TernaryFilter::make('profitable')
                    ->label('Profitabilitas')
                    ->placeholder('Semua')
                    ->trueLabel('Untung')
                    ->falseLabel('Rugi')
                    ->queries(
                        true: fn($query) => $query->where('gross_profit', '>=', 0),
                        false: fn($query) => $query->where('gross_profit', '<', 0),
                    ),
            ], layout: FiltersLayout::Modal)

            ->recordActions([
                Actions\ViewAction::make()
                    ->color('info'),
                Actions\Action::make('view_project')
                    ->label('Lihat Proyek')
                    ->button()
                    ->color('primary')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn($record) => ProjectResource::getUrl('view', ['record' => $record->project_id]))
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('calculated_at', 'desc')
            ->striped();
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Informasi Proyek')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('project.project_code')
                            ->label('Kode Proyek'),
                        TextEntry::make('project.project_name')
                            ->label('Nama Proyek'),
                        TextEntry::make('project.client_name')
                            ->label('Nama Klien')
                            ->columnSpan(2),
                        TextEntry::make('project.status')
                            ->label('Status Proyek')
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
                                'completed' => 'info',
                                'on_hold' => 'warning',
                                'cancelled' => 'danger',
                                'draft' => 'gray',
                                default => 'gray',
                            }),
                    ]),
                Section::make('Ringkasan Laba Rugi')
                    ->description('Angka dihitung otomatis dari pembayaran dan pengeluaran proyek.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('total_revenue')
                            ->label('Total Pendapatan')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                            ->visible(fn() => auth()->user()->isAdmin()),
                        TextEntry::make('total_expenses')
                            ->label('Total Pengeluaran')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                            ->visible(fn() => auth()->user()->isAdmin()),
                        TextEntry::make('gross_profit')
                            ->label('Laba / Rugi Kotor')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                            ->color(fn($state) => $state >= 0 ? 'success' : 'danger')
                            ->weight(fn($state) => $state >= 0 ? 'bold' : 'normal')
                            ->visible(fn() => auth()->user()->isAdmin()),
                        TextEntry::make('profit_margin')
                            ->label('Margin Laba')
                            ->formatStateUsing(fn(?string $state): ?string => $state !== null ? number_format((float) $state, 2, ',', '.') . '%' : null)
                            ->color(fn($state) => $state !== null && $state >= 0 ? 'success' : 'danger')
                            ->visible(fn() => auth()->user()->isAdmin()),
                        TextEntry::make('profit_status')
                            ->label('Status')
                            ->state(fn(Model $record): string => $record->gross_profit >= 0 ? 'Untung' : 'Rugi')
                            ->badge()
                            ->color(fn(Model $record): string => $record->gross_profit >= 0 ? 'success' : 'danger')
                            ->visible(fn() => auth()->user()->isAdmin()),
                        TextEntry::make('calculated_at')
                            ->label('Terakhir Dihitung')
                            ->dateTime('d M Y H:i')
                            ->columnSpan(2),
                    ])
                    ->visible(fn() => auth()->user()->isAdmin()),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjectProfitLosses::route('/'),
            'view' => Pages\ViewProjectProfitLoss::route('/{record}'),
        ];
    }
}
