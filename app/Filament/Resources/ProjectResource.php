<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Filament\Resources\ProjectResource\RelationManagers;
use App\Models\Project;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;
use Carbon\Carbon;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-briefcase';

    protected static UnitEnum|string|null $navigationGroup = 'Main Menu';

    protected static ?string $navigationLabel = 'Proyek';

    protected static ?string $modelLabel = 'Proyek';

    protected static ?string $pluralModelLabel = 'Proyek';

    protected static ?string $recordTitleAttribute = 'project_name';

    protected static ?int $navigationSort = 10;

    protected static int $globalSearchResultsLimit = 10;

    public static function getGlobalSearchResultTitle($record): string
    {
        return $record->project_name;
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['project_code', 'project_name', 'client_name', 'bidang', 'description'];
    }

    public static function getGlobalSearchResultDetails($record): array
    {
        $details = [
            'Kode' => $record->project_code,
            'Klien' => $record->client_name,
            'Status' => match ($record->status) {
                'draft' => 'Draf',
                'active' => 'Aktif',
                'on_hold' => 'Ditunda',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
                default => '-',
            },
        ];

        if (auth()->user()->isAdmin()) {
            $details['Nilai'] = 'Rp ' . number_format($record->total_value, 0, ',', '.');
        }

        return $details;
    }

    public static function getGlobalSearchEloquentQuery(): Builder
    {
        return parent::getGlobalSearchEloquentQuery()->with(['paymentTerms', 'expenses']);
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::count() > 5 ? 'success' : 'warning';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Informasi Proyek')
                    ->description('Lengkapi data dasar proyek untuk membantu proses monitoring.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('project_code')
                            ->label('Kode Proyek')
                            ->placeholder('Masukkan kode proyek unik')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('project_name')
                            ->label('Nama Proyek')
                            ->placeholder('Masukkan nama proyek')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('client_name')
                            ->label('Nama Klien')
                            ->placeholder('Masukkan nama klien')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('bidang')
                            ->label('Bidang')
                            ->placeholder('Contoh: Konstruksi, Interior, Infrastruktur')
                            ->maxLength(255),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->placeholder('Pilih status proyek')
                            ->options([
                                'draft' => 'Draf',
                                'active' => 'Aktif',
                                'on_hold' => 'Ditunda',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->required()
                            ->native(false),
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->placeholder('Tuliskan deskripsi proyek (opsional)')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ]),
                Section::make('Jadwal & Nilai Proyek')
                    ->description('Atur jadwal pelaksanaan dan nilai kontrak proyek.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->placeholder('Pilih tanggal mulai')
                            ->required()
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                $endDate = $get('end_date');
                                if ($state && $endDate) {
                                    $start = Carbon::parse($state);
                                    $end = Carbon::parse($endDate);
                                    $duration = $start->diffInDays($end);
                                    $set('duration_days', $duration);
                                }
                            }),
                        Forms\Components\DatePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->placeholder('Pilih tanggal selesai')
                            ->required()
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                $startDate = $get('start_date');
                                if ($startDate && $state) {
                                    $start = Carbon::parse($startDate);
                                    $end = Carbon::parse($state);
                                    $duration = $start->diffInDays($end);
                                    $set('duration_days', $duration);
                                }
                            }),
                        Forms\Components\TextInput::make('duration_days')
                            ->label('Durasi (Hari)')
                            ->placeholder('Masukkan durasi dalam hari')
                            ->numeric()
                            ->minValue(0)
                            ->inputMode('numeric')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('total_value')
                            ->label('Nilai Kontrak')
                            ->placeholder('Masukkan total nilai kontrak')
                            ->minValue(0)
                            ->inputMode('numeric')
                            ->required()
                            ->columnSpanFull()
                            ->visible(fn() => auth()->user()->isAdmin())
                            ->mask(RawJs::make("value => {
                                let digits = value.replace(/\\D/g, '');
                                if (!digits) return '';
                                return digits.replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');
                            }"))
                            ->formatStateUsing(fn(?float $state) => $state !== null && $state !== 0 ? number_format((int) $state, 0, ',', '.') : null)
                            ->dehydrateStateUsing(fn(?string $state) => $state !== null && $state !== '' ? (float) str_replace('.', '', $state) : null),
                        Forms\Components\Placeholder::make('summary_all_tabs')
                            ->label('Total Nilai Semua Tab')
                            ->columnSpanFull()
                            ->content(function (?Model $record) {
                                if (!$record) {
                                    return 'Rp 0';
                                }
                                $rab = (int) ($record->projectDetails()->sum('total_price') ?? 0);
                                $material = (int) ($record->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Material'))->sum('amount') ?? 0);
                                $tools = (int) ($record->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Alat Kerja'))->sum('amount') ?? 0);
                                $labor = (int) ($record->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Upah Pekerja'))->sum('amount') ?? 0);
                                $ops = (int) ($record->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Operasional'))->sum('amount') ?? 0);
                                $extra = (int) ($record->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Tambahan'))->sum('amount') ?? 0);
                                $total = $rab + $material + $tools + $labor + $ops + $extra;
                                return 'Rp ' . number_format($total, 0, ',', '.');
                            })
                            ->visible(fn() => auth()->user()->isAdmin()),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('No')
                    ->formatStateUsing(fn($state, $rowLoop) => $rowLoop->iteration)
                    ->sortable(),
                Tables\Columns\TextColumn::make('project_code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('project_name')
                    ->label('Proyek')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('client_name')
                    ->label('Klien')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bidang')
                    ->label('Bidang')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('total_value')
                    ->label('Nilai Kontrak')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->visible(fn() => auth()->user()->isAdmin()),
                Tables\Columns\TextColumn::make('status')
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
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Mulai')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_date')
                    ->label('Selesai')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draf',
                        'active' => 'Aktif',
                        'on_hold' => 'Ditunda',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ]),
                Tables\Filters\Filter::make('start_date')
                    ->label('Tanggal Mulai')
                    ->form([
                        Forms\Components\DatePicker::make('start_from')
                            ->label('Mulai dari')
                            ->native(false),
                        Forms\Components\DatePicker::make('start_until')
                            ->label('Sampai dengan')
                            ->native(false),
                    ])
                    ->query(
                        fn(Builder $query, array $data) => $query
                            ->when(
                                $data['start_from'] ?? null,
                                fn(Builder $query, string $date) => $query->whereDate('start_date', '>=', $date),
                            )
                            ->when(
                                $data['start_until'] ?? null,
                                fn(Builder $query, string $date) => $query->whereDate('start_date', '<=', $date),
                            )
                    ),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->color('info'),
                Actions\EditAction::make()
                    ->color('warning'),
                Actions\DeleteAction::make()
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('project_code', 'asc');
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
                        TextEntry::make('project_code')
                            ->label('Kode Proyek'),
                        TextEntry::make('project_name')
                            ->label('Nama Proyek'),
                        TextEntry::make('client_name')
                            ->label('Nama Klien')
                            ->columnSpan(2),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'draft' => 'Draf',
                                'active' => 'Aktif',
                                'on_hold' => 'Ditunda',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                                default => ucfirst($state),
                            })
                            ->color(fn(string $state): string => match ($state) {
                                'draft' => 'gray',
                                'active' => 'success',
                                'on_hold' => 'warning',
                                'completed' => 'primary',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('duration_days')
                            ->label('Durasi')
                            ->formatStateUsing(fn(?int $state): string => $state ? $state . ' hari' : '-'),
                        TextEntry::make('total_value')
                            ->label('Nilai Kontrak')
                            ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                            ->visible(fn() => auth()->user()->isAdmin()),
                        TextEntry::make('id')
                            ->label('Total Pengeluaran')
                            ->columnSpanFull()
                            ->formatStateUsing(fn($state, ?Model $record): string => 'Rp ' . number_format(($record?->expenses()->sum('amount')) ?? 0, 0, ',', '.'))
                            ->visible(fn() => auth()->user()->isAdmin()),
                        TextEntry::make('start_date')
                            ->label('Tanggal Mulai')
                            ->date('d M Y'),
                        TextEntry::make('end_date')
                            ->label('Tanggal Selesai')
                            ->date('d M Y'),
                        TextEntry::make('description')
                            ->label('Deskripsi')
                            ->columnSpanFull()
                            ->placeholder('Belum ada deskripsi'),
                    ]),
                Section::make('Aktivitas & Ringkasan')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Dibuat')
                            ->dateTime('d M Y H:i'),
                        TextEntry::make('updated_at')
                            ->label('Diperbarui')
                            ->dateTime('d M Y H:i'),
                        TextEntry::make('id')
                            ->label('Jumlah Termin Pembayaran')
                            ->formatStateUsing(fn($state, ?Model $record): string => ($record?->paymentTerms()->count() ?? 0) . ' termin')
                            ->badge()
                            ->color('primary')
                            ->visible(fn() => auth()->user()->isAdmin()),
                        TextEntry::make('id')
                            ->label('Total Pengeluaran')
                            ->formatStateUsing(fn($state, ?Model $record): string => 'Rp ' . number_format(($record?->expenses()->sum('amount')) ?? 0, 0, ',', '.'))
                            ->visible(fn() => auth()->user()->isAdmin()),
                        TextEntry::make('id')
                            ->label('Jumlah Item Proyek')
                            ->formatStateUsing(fn($state, ?Model $record): string => ($record?->projectDetails()->count() ?? 0) . ' item')
                            ->badge()
                            ->color('info'),
                        TextEntry::make('id')
                            ->label('Total Laba')
                            ->formatStateUsing(function ($state, ?Model $record): string {
                                $totalIncomes = $record?->incomes()->sum('amount') ?? 0;
                                $totalExpenses = $record?->expenses()->sum('amount') ?? 0;
                                $profit = $totalIncomes - $totalExpenses;
                                return 'Rp ' . number_format($profit, 0, ',', '.');
                            })
                            ->color(
                                fn($state, ?Model $record): string => (($record?->incomes()->sum('amount') ?? 0) - ($record?->expenses()->sum('amount') ?? 0)) >= 0 ? 'success' : 'danger'
                            )
                            ->visible(fn() => auth()->user()->isAdmin()),
                    ]),
            ]);
    }
    public static function getRelations(): array
    {
        // Base relations untuk semua user (tab pengeluaran)
        $relations = [
            RelationManagers\MaterialExpensesRelationManager::class,
            RelationManagers\AlatKerjaExpensesRelationManager::class,
            RelationManagers\UpahPekerjaExpensesRelationManager::class,
            RelationManagers\OperasionalExpensesRelationManager::class,
            RelationManagers\TambahanExpensesRelationManager::class,
        ];

        // Admin bisa melihat Payment Terms (Termin Pembayaran)
        if (auth()->user()?->isAdmin()) {
            array_unshift($relations, RelationManagers\PaymentTermsRelationManager::class);
        }

        return $relations;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
            'view' => Pages\ViewProject::route('/{record}'),
        ];
    }
}
