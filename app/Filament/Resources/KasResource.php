<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KasResource\Pages;
use App\Models\OfficeExpense;
use App\Models\OfficeIncome;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class KasResource extends Resource
{
    protected static ?string $model = OfficeIncome::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';

    protected static UnitEnum|string|null $navigationGroup = 'Main Menu';

    protected static ?string $navigationLabel = 'Kas';

    protected static ?string $modelLabel = 'Kas';

    protected static ?string $pluralModelLabel = 'Kas';

    protected static ?int $navigationSort = 50;

    public static function getNavigationBadge(): ?string
    {
        $incomeCount = OfficeIncome::count();
        $expenseCount = OfficeExpense::count();
        return (string) ($incomeCount + $expenseCount);
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Data Pemasukan/Pengeluaran Kantor')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Forms\Components\DatePicker::make('date')
                            ->label('Tanggal')
                            ->required()
                            ->native(false)
                            ->default(now()),
                        Forms\Components\TextInput::make('description')
                            ->label('Uraian')
                            ->placeholder('Masukkan uraian')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('amount')
                            ->label('Nilai')
                            ->placeholder('Masukkan nilai')
                            ->required()
                            ->minValue(0)
                            ->inputMode('numeric')
                            ->mask(RawJs::make("value => {
                                let digits = value.replace(/\\D/g, '');
                                if (!digits) return '';
                                return digits.replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');
                            }"))
                            ->formatStateUsing(fn(?float $state) => $state !== null && $state !== 0 ? number_format((int) $state, 0, ',', '.') : null)
                            ->dehydrateStateUsing(fn(?string $state) => $state !== null && $state !== '' ? (float) str_replace('.', '', $state) : null),
                        Forms\Components\Textarea::make('notes')
                            ->label('Keterangan')
                            ->placeholder('Keterangan (opsional)')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('No')->rowIndex(),
                Tables\Columns\TextColumn::make('date')
                    ->label('Tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('description')
                    ->label('Uraian')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Nilai')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('notes')
                    ->label('Keterangan')
                    ->limit(50)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('creator.name')
                    ->label('Dibuat Oleh')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('month')
                    ->label('Bulan')
                    ->options([
                        '01' => 'Januari',
                        '02' => 'Februari',
                        '03' => 'Maret',
                        '04' => 'April',
                        '05' => 'Mei',
                        '06' => 'Juni',
                        '07' => 'Juli',
                        '08' => 'Agustus',
                        '09' => 'September',
                        '10' => 'Oktober',
                        '11' => 'November',
                        '12' => 'Desember',
                    ])
                    ->query(fn(Builder $query, array $data) => $query->when(
                        $data['value'],
                        fn(Builder $query, string $month) => $query->whereMonth('date', $month)
                    )),
                Tables\Filters\SelectFilter::make('year')
                    ->label('Tahun')
                    ->options(function () {
                        $currentYear = now()->year;
                        $years = [];
                        for ($i = $currentYear - 5; $i <= $currentYear + 1; $i++) {
                            $years[$i] = (string) $i;
                        }
                        return $years;
                    })
                    ->query(fn(Builder $query, array $data) => $query->when(
                        $data['value'],
                        fn(Builder $query, string $year) => $query->whereYear('date', $year)
                    )),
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
            ->defaultSort('date', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPemasukan::route('/'),
            'pemasukan' => Pages\ListPemasukan::route('/pemasukan'),
            'pengeluaran' => Pages\ListPengeluaran::route('/pengeluaran'),
        ];
    }
}
