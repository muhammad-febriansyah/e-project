<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentTermResource\Pages;
use App\Models\PaymentTerm;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use UnitEnum;

class PaymentTermResource extends Resource
{
    protected static ?string $model = PaymentTerm::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static UnitEnum|string|null $navigationGroup = 'Main Menu';

    protected static ?string $navigationLabel = 'Termin Pembayaran';

    protected static ?string $modelLabel = 'Termin Pembayaran';

    protected static ?string $pluralModelLabel = 'Termin Pembayaran';

    protected static ?string $recordTitleAttribute = 'description';

    protected static int $globalSearchResultsLimit = 10;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['description', 'project.project_name', 'project.project_code'];
    }

    public static function getGlobalSearchResultDetails($record): array
    {
        return [
            'Proyek' => $record->project?->project_name,
            'Termin' => 'Termin ke-' . $record->term_number,
            'Jumlah' => 'Rp ' . number_format($record->amount, 0, ',', '.'),
            'Status' => match ($record->status) {
                'pending' => 'Menunggu',
                'paid' => 'Terbayar',
                'overdue' => 'Terlambat',
                'cancelled' => 'Dibatalkan',
                default => '-',
            },
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $pendingCount = static::getModel()::where('status', 'pending')->count();
        if ($pendingCount > 10)
            return 'danger';
        if ($pendingCount > 5)
            return 'warning';
        return 'success';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Termin yang menunggu pembayaran';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Termin Pembayaran')
                    ->description('Atur jadwal pencairan pembayaran proyek agar aliran kas tetap terkontrol.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('project_id')
                            ->label('Proyek')
                            ->placeholder('Pilih proyek')
                            ->relationship('project', 'project_name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('term_number')
                            ->label('Nomor Termin')
                            ->placeholder('Masukkan urutan termin')
                            ->numeric()
                            ->minValue(0)
                            ->inputMode('numeric')
                            ->required(),
                        Forms\Components\TextInput::make('term_name')
                            ->label('Nama Termin')
                            ->placeholder('Masukkan nama termin')
                            ->required()
                            ->maxLength(100),
                        Forms\Components\TextInput::make('percentage')
                            ->label('Persentase')
                            ->placeholder('Masukkan persentase termin')
                            ->numeric()
                            ->minValue(0)
                            ->inputMode('numeric')
                            ->suffix('%'),
                        Forms\Components\TextInput::make('amount')
                            ->label('Nominal')
                            ->placeholder('Masukkan nominal termin')
                            ->minValue(0)
                            ->inputMode('numeric')
                            ->required()
                            ->columnSpanFull()
                            ->mask(RawJs::make("value => {
                                let digits = value.replace(/\\D/g, '');
                                if (!digits) return '';
                                return digits.replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');
                            }"))
                            ->formatStateUsing(fn(?float $state) => $state !== null && $state !== 0 ? number_format((int) $state, 0, ',', '.') : null)
                            ->dehydrateStateUsing(fn(?string $state) => $state !== null && $state !== '' ? (float) str_replace('.', '', $state) : null),
                        Forms\Components\DatePicker::make('due_date')
                            ->label('Jatuh Tempo')
                            ->placeholder('Pilih tanggal jatuh tempo')
                            ->native(false),
                        Forms\Components\DatePicker::make('payment_date')
                            ->label('Tanggal Pembayaran')
                            ->placeholder('Pilih tanggal pembayaran')
                            ->native(false),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->placeholder('Pilih status termin')
                            ->options([
                                'pending' => 'Menunggu',
                                'partial' => 'Sebagian Dibayar',
                                'paid' => 'Lunas',
                                'overdue' => 'Terlambat',
                            ])
                            ->required()
                            ->native(false),
                        Forms\Components\Textarea::make('notes')
                            ->label('Catatan')
                            ->placeholder('Tambahkan catatan tambahan (opsional)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('No')->rowIndex(),
                Tables\Columns\TextColumn::make('project.project_name')
                    ->label('Proyek')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('term_number')
                    ->label('Termin')
                    ->sortable(),
                Tables\Columns\TextColumn::make('term_name')
                    ->label('Nama Termin')
                    ->searchable(),
                Tables\Columns\TextColumn::make('percentage')
                    ->label('Persentase')
                    ->formatStateUsing(fn(?string $state) => $state !== null ? rtrim(rtrim(number_format((float) $state, 2), '0'), '.') . '%' : null)
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Nominal')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_date')
                    ->label('Tanggal Pembayaran')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn(?string $state) => match ($state) {
                        'pending' => 'Menunggu',
                        'partial' => 'Sebagian Dibayar',
                        'paid' => 'Lunas',
                        'overdue' => 'Terlambat',
                        default => '-',
                    })
                    ->badge()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Menunggu',
                        'partial' => 'Sebagian Dibayar',
                        'paid' => 'Lunas',
                        'overdue' => 'Terlambat',
                    ]),
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Proyek')
                    ->relationship('project', 'project_name'),
            ])
            ->recordActions([
                Actions\EditAction::make()
                    ->color('warning'),
                Actions\DeleteAction::make()
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPaymentTerms::route('/'),
            'create' => Pages\CreatePaymentTerm::route('/create'),
            'edit' => Pages\EditPaymentTerm::route('/{record}/edit'),
        ];
    }
}
