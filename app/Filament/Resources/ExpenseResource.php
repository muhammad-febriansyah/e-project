<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseResource\Pages;
use App\Models\Expense;
use App\Filament\Resources\ExpenseCategoryResource;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use UnitEnum;

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-banknotes';

    protected static UnitEnum|string|null $navigationGroup = 'Main Menu';

    protected static ?string $navigationLabel = 'Pengeluaran';

    protected static ?string $modelLabel = 'Pengeluaran';

    protected static ?string $pluralModelLabel = 'Pengeluaran';

    protected static ?string $recordTitleAttribute = 'description';

    protected static ?int $navigationSort = 21;

    public static function canAccess(): bool
    {
        return false;
    }
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected static int $globalSearchResultsLimit = 10;

    public static function getGloballySearchableAttributes(): array
    {
        return ['description', 'project.project_name', 'category.category_name'];
    }

    public static function getGlobalSearchResultDetails($record): array
    {
        return [
            'Proyek' => $record->project?->project_name,
            'Kategori' => $record->category?->category_name,
            'Jumlah' => 'Rp ' . number_format($record->amount, 0, ',', '.'),
            'Tanggal' => $record->expense_date?->format('d M Y'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        $count = static::getModel()::count();
        if ($count > 50) return 'danger';
        if ($count > 20) return 'warning';
        return 'success';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Detail Biaya')
                    ->description('Isi informasi biaya proyek dengan lengkap untuk memudahkan pelacakan keuangan.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('project_id')
                            ->label('Proyek')
                            ->placeholder('Pilih proyek terkait')
                            ->relationship('project', 'project_name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('category_id')
                            ->label('Kategori')
                            ->placeholder('Pilih kategori pengeluaran')
                            ->relationship('category', 'category_name')
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('expense_name')
                            ->label('Nama Biaya')
                            ->placeholder('Masukkan nama biaya')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('amount')
                            ->label('Jumlah')
                            ->placeholder('Masukkan jumlah biaya')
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
                        Forms\Components\DatePicker::make('expense_date')
                            ->label('Tanggal Biaya')
                            ->placeholder('Pilih tanggal biaya')
                            ->required()
                            ->native(false),
                        Forms\Components\Select::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->placeholder('Pilih metode pembayaran')
                            ->options([
                                'cash' => 'Tunai',
                                'transfer' => 'Transfer Bank',
                                'credit_card' => 'Kartu Kredit',
                                'check' => 'Cek',
                            ])
                            ->default('transfer')
                            ->required()
                            ->native(false),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->placeholder('Pilih status pembayaran')
                            ->options([
                                'pending' => 'Menunggu',
                                'approved' => 'Disetujui',
                                'paid' => 'Dibayar',
                                'rejected' => 'Ditolak',
                            ])
                            ->default('pending')
                            ->required()
                            ->native(false),
                        Forms\Components\TextInput::make('vendor_name')
                            ->label('Vendor')
                            ->placeholder('Masukkan nama vendor (opsional)')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('receipt_number')
                            ->label('Nomor Kwitansi')
                            ->placeholder('Masukkan nomor kwitansi (opsional)')
                            ->maxLength(100),
                        Forms\Components\Textarea::make('description')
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
                TextColumn::make("No")->rowIndex(),
                Tables\Columns\TextColumn::make('project.project_name')
                    ->label('Proyek')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('category.category_name')
                    ->label('Kategori')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('expense_name')
                    ->label('Nama Biaya')
                    ->searchable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('expense_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->formatStateUsing(fn(?string $state) => match ($state) {
                        'cash' => 'Tunai',
                        'transfer' => 'Transfer Bank',
                        'credit_card' => 'Kartu Kredit',
                        'check' => 'Cek',
                        default => '-',
                    })
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn(?string $state) => match ($state) {
                        'pending' => 'Menunggu',
                        'approved' => 'Disetujui',
                        'paid' => 'Dibayar',
                        'rejected' => 'Ditolak',
                        default => '-',
                    })
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                // Actions\Action::make('categories')
                //     ->label('Kategori Pengeluaran')
                //     ->icon('heroicon-o-tag')
                //     ->color('primary')
                //     ->url(fn() => ExpenseCategoryResource::getUrl())
                //     ->openUrlInNewTab(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Proyek')
                    ->relationship('project', 'project_name'),
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'category_name'),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Menunggu',
                        'approved' => 'Disetujui',
                        'paid' => 'Dibayar',
                        'rejected' => 'Ditolak',
                    ]),
                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'cash' => 'Tunai',
                        'transfer' => 'Transfer Bank',
                        'credit_card' => 'Kartu Kredit',
                        'check' => 'Cek',
                    ]),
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
            'index' => Pages\ListExpenses::route('/'),
            'create' => Pages\CreateExpense::route('/create'),
            'edit' => Pages\EditExpense::route('/{record}/edit'),
        ];
    }
}
