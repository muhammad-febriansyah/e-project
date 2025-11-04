<?php

namespace App\Filament\Resources\Incomes;

use App\Filament\Resources\Incomes\Pages\CreateIncome;
use App\Filament\Resources\Incomes\Pages\EditIncome;
use App\Filament\Resources\Incomes\Pages\ListIncomes;
use App\Filament\Resources\Incomes\RelationManagers;
use App\Filament\Resources\Incomes\Schemas\IncomeForm;
use App\Filament\Resources\Incomes\Tables\IncomesTable;
use App\Models\Income;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class IncomeResource extends Resource
{
    protected static ?string $model = Income::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static UnitEnum|string|null $navigationGroup = 'Main Menu';

    protected static ?string $navigationLabel = 'Pemasukan';

    protected static ?string $modelLabel = 'Pemasukan';

    protected static ?string $pluralModelLabel = 'Pemasukan';

    protected static ?string $recordTitleAttribute = 'item_name';

    protected static ?int $navigationSort = 20;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return IncomeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IncomesTable::configure($table);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Informasi Proyek')
                    ->description('Detail lengkap proyek untuk referensi cepat.')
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
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn(?string $state): string => match ($state) {
                                'draft' => 'Draf',
                                'active' => 'Aktif',
                                'on_hold' => 'Ditunda',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                                default => ucfirst($state ?? '-'),
                            })
                            ->color(fn(?string $state): string => match ($state) {
                                'draft' => 'gray',
                                'active' => 'success',
                                'on_hold' => 'warning',
                                'completed' => 'primary',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('project.duration_days')
                            ->label('Durasi')
                            ->formatStateUsing(fn(?int $state): string => $state ? $state . ' hari' : '-'),
                        TextEntry::make('project.total_value')
                            ->label('Nilai Kontrak')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                        TextEntry::make('project.id')
                            ->label('Total Pengeluaran')
                            ->columnSpanFull()
                            ->formatStateUsing(fn($state, ?Model $record): string => 'Rp ' . number_format(($record?->project?->expenses()->sum('amount')) ?? 0, 0, ',', '.')),
                        TextEntry::make('project.start_date')
                            ->label('Tanggal Mulai')
                            ->date('d M Y'),
                        TextEntry::make('project.end_date')
                            ->label('Tanggal Selesai')
                            ->date('d M Y'),
                        TextEntry::make('project.description')
                            ->label('Deskripsi')
                            ->columnSpanFull()
                            ->placeholder('Belum ada deskripsi'),
                    ]),
                Section::make('Aktivitas & Ringkasan Proyek')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('project.created_at')
                            ->label('Dibuat')
                            ->dateTime('d M Y H:i'),
                        TextEntry::make('project.updated_at')
                            ->label('Diperbarui')
                            ->dateTime('d M Y H:i'),
                        TextEntry::make('project.id')
                            ->label('Jumlah Termin Pembayaran')
                            ->formatStateUsing(fn($state, ?Model $record): string => ($record?->project?->paymentTerms()->count() ?? 0) . ' termin')
                            ->badge()
                            ->color('primary'),
                        TextEntry::make('project.id')
                            ->label('Total Pengeluaran')
                            ->formatStateUsing(fn($state, ?Model $record): string => 'Rp ' . number_format(($record?->project?->expenses()->sum('amount')) ?? 0, 0, ',', '.')),
                        TextEntry::make('project.id')
                            ->label('Jumlah Item Proyek')
                            ->formatStateUsing(fn($state, ?Model $record): string => ($record?->project?->projectDetails()->count() ?? 0) . ' item')
                            ->badge()
                            ->color('info'),
                        TextEntry::make('project.id')
                            ->label('Total Laba')
                            ->formatStateUsing(function ($state, ?Model $record): string {
                                $totalIncomes = $record?->project?->incomes()->sum('amount') ?? 0;
                                $totalExpenses = $record?->project?->expenses()->sum('amount') ?? 0;
                                $profit = $totalIncomes - $totalExpenses;
                                return 'Rp ' . number_format($profit, 0, ',', '.');
                            })
                            ->color(
                                fn($state, ?Model $record): string => (($record?->project?->incomes()->sum('amount') ?? 0) - ($record?->project?->expenses()->sum('amount') ?? 0)) >= 0 ? 'success' : 'danger'
                            ),
                    ]),
                // Section::make('Detail Pemasukan')
                //     ->columnSpanFull()
                //     ->columns(2)
                //     ->schema([
                //         TextEntry::make('item_name')
                //             ->label('Nama Item')
                //             ->columnSpan(2),
                //         TextEntry::make('description')
                //             ->label('Deskripsi')
                //             ->columnSpan(2)
                //             ->placeholder('Tidak ada deskripsi'),
                //         TextEntry::make('quantity')
                //             ->label('Kuantitas')
                //             ->numeric(decimalPlaces: 2),
                //         TextEntry::make('unit')
                //             ->label('Satuan'),
                //         TextEntry::make('unit_price')
                //             ->label('Harga Satuan')
                //             ->money('IDR'),
                //         TextEntry::make('amount')
                //             ->label('Total Pemasukan')
                //             ->money('IDR')
                //             ->weight('bold')
                //             ->color('success'),
                //     ]),
                // Section::make('Sumber & Pembayaran')
                //     ->columnSpanFull()
                //     ->columns(2)
                //     ->schema([
                //         TextEntry::make('income_date')
                //             ->label('Tanggal Pemasukan')
                //             ->date('d M Y'),
                //         TextEntry::make('payment_method')
                //             ->label('Metode Pembayaran')
                //             ->formatStateUsing(fn(?string $state) => match ($state) {
                //                 'cash' => 'Tunai',
                //                 'transfer' => 'Transfer',
                //                 'check' => 'Cek',
                //                 'credit' => 'Kredit',
                //                 default => '-',
                //             })
                //             ->badge(),
                //         TextEntry::make('income_source')
                //             ->label('Sumber Pemasukan')
                //             ->placeholder('-')
                //             ->columnSpan(2),
                //         TextEntry::make('status')
                //             ->label('Status')
                //             ->formatStateUsing(fn(?string $state) => match ($state) {
                //                 'pending' => 'Pending',
                //                 'received' => 'Diterima',
                //                 default => '-',
                //             })
                //             ->badge()
                //             ->color(fn(string $state): string => match ($state) {
                //                 'received' => 'success',
                //                 'pending' => 'warning',
                //                 default => 'gray',
                //             }),
                //     ]),
                // Section::make('Dokumen & Catatan')
                //     ->columnSpanFull()
                //     ->schema([
                //         TextEntry::make('file_path')
                //             ->label('File Lampiran')
                //             ->placeholder('Tidak ada file')
                //             ->url(fn($state) => $state ? asset('storage/' . $state) : null)
                //             ->openUrlInNewTab(),
                //         TextEntry::make('notes')
                //             ->label('Catatan')
                //             ->placeholder('Tidak ada catatan')
                //             ->columnSpan(2),
                //     ]),
                // Section::make('Informasi Sistem')
                //     ->columnSpanFull()
                //     ->columns(2)
                //     ->schema([
                //         TextEntry::make('created_at')
                //             ->label('Dibuat pada')
                //             ->dateTime('d M Y H:i'),
                //         TextEntry::make('updated_at')
                //             ->label('Terakhir diperbarui')
                //             ->dateTime('d M Y H:i'),
                //     ]),
            ]);
    }

    public static function getRelations(): array
    {
        // Tabs at the top of the page using Relation Managers, per Filament docs.
        return [
            RelationManagers\ProgressRelationManager::class,
            RelationManagers\PencairanRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIncomes::route('/'),
            'create' => CreateIncome::route('/create'),
            'create-progress' => Pages\CreateProgressIncome::route('/create-progress'),
            'edit' => EditIncome::route('/{record}/edit'),
            'view' => Pages\ViewIncome::route('/{record}'),
        ];
    }
}
