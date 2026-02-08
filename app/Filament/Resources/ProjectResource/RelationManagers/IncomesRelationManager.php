<?php

namespace App\Filament\Resources\ProjectResource\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\RawJs;

class IncomesRelationManager extends RelationManager
{
    protected static string $relationship = 'incomes';

    protected static ?string $title = 'Pemasukan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\ToggleButtons::make('type')
                    ->label('Jenis Pemasukan')
                    ->inline()
                    ->options([
                        'progress' => 'Progress',
                        'pencairan' => 'Pencairan Project',
                    ])
                    ->default('progress')

                    ->required(),
                Forms\Components\TextInput::make('item_name')
                    ->label('Nama Item Pemasukan')
                    ->placeholder('Contoh: Termin 1, Pembayaran Progress, dll')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('description')
                    ->label('Deskripsi')
                    ->placeholder('Deskripsi detail pemasukan')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('quantity')
                    ->label('Kuantitas')
                    ->numeric()
                    ->minValue(0)
                    ->inputMode('numeric')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set, Get $get): void {
                        $quantity = max(1, (float) ($state ?? 1));
                        $unitPrice = (float) str_replace('.', '', ($get('unit_price') ?? '0'));
                        $total = $unitPrice * $quantity;
                        $set('amount', number_format((int) $total, 0, ',', '.'));
                    }),
                Forms\Components\TextInput::make('unit')
                    ->label('Satuan')
                    ->placeholder('m2, m3, unit, ls, dll')
                    ->maxLength(50),
                Forms\Components\TextInput::make('unit_price')
                    ->label('Harga Satuan')
                    ->minValue(0)
                    ->inputMode('numeric')
                    ->required()
                    ->live()
                    ->mask(RawJs::make("value => {
                        let digits = value.replace(/\\D/g, '');
                        if (!digits) return '';
                        return digits.replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');
                    }"))
                    ->formatStateUsing(fn(?float $state) => $state !== null && $state !== 0 ? number_format((int) $state, 0, ',', '.') : null)
                    ->dehydrateStateUsing(fn(?string $state) => $state !== null && $state !== '' ? (float) str_replace('.', '', $state) : null)
                    ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                        $unitPrice = (float) str_replace('.', '', ($state ?? '0'));
                        $quantity = max(1, (float) ($get('quantity') ?? 1));
                        $total = $unitPrice * $quantity;
                        $set('amount', number_format((int) $total, 0, ',', '.'));
                    }),
                Forms\Components\TextInput::make('amount')
                    ->label('Total Pemasukan')
                    ->minValue(0)
                    ->inputMode('numeric')
                    ->required()
                    ->readOnly()
                    ->mask(RawJs::make("value => {
                        let digits = value.replace(/\\D/g, '');
                        if (!digits) return '';
                        return digits.replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');
                    }"))
                    ->formatStateUsing(fn(?float $state) => $state !== null && $state !== 0 ? number_format((int) $state, 0, ',', '.') : null)
                    ->dehydrateStateUsing(fn(?string $state) => $state !== null && $state !== '' ? (float) str_replace('.', '', $state) : null),
                Forms\Components\DatePicker::make('income_date')
                    ->label('Tanggal Pemasukan')
                    ->required()

                    ->default(now()),
                Forms\Components\Select::make('payment_method')
                    ->label('Metode Pembayaran')
                    ->options([
                        'cash' => 'Tunai',
                        'transfer' => 'Transfer',
                        'check' => 'Cek',
                        'credit' => 'Kredit',
                    ])
                ,
                Forms\Components\Select::make('income_source')
                    ->label('Sumber Pemasukan')
                    ->placeholder('Pilih atau ketik sumber pemasukan')
                    ->options([
                        'Bank Mandiri' => 'Bank Mandiri',
                        'Bank BCA' => 'Bank BCA',
                        'Bank BNI' => 'Bank BNI',
                        'Bank BRI' => 'Bank BRI',
                        'Pinjaman Teman' => 'Pinjaman Teman',
                        'Pinjaman Keluarga' => 'Pinjaman Keluarga',
                        'Modal Sendiri' => 'Modal Sendiri',
                        'Investor' => 'Investor',
                        'Koperasi' => 'Koperasi',
                    ])
                    ->searchable()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('value')
                            ->label('Nama Sumber Pemasukan')
                            ->placeholder('Contoh: Bank Syariah Indonesia')
                            ->required(),
                    ])
                    ->createOptionUsing(function ($data) {
                        return $data['value'];
                    })

                    ->columnSpanFull(),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'received' => 'Diterima',
                    ])
                    ->required()
                    ->default('received')
                ,
                Forms\Components\FileUpload::make('file_path')
                    ->label('Upload File (Opsional)')
                    ->disk('public')
                    ->directory('income-files')
                    ->acceptedFileTypes(['application/pdf', 'image/*'])
                    ->maxSize(5120)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('notes')
                    ->label('Catatan')
                    ->maxLength(65535)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('item_name')
            ->columns([
                Tables\Columns\TextColumn::make('No')->rowIndex(),
                Tables\Columns\TextColumn::make('item_name')
                    ->label('Nama Item')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Qty')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('unit')
                    ->label('Satuan'),
                Tables\Columns\TextColumn::make('unit_price')
                    ->label('Harga Satuan')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Total')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()
                        ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                        ->label('Total Keseluruhan')),
                Tables\Columns\TextColumn::make('income_date')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Metode')
                    ->formatStateUsing(fn(?string $state) => match ($state) {
                        'cash' => 'Tunai',
                        'transfer' => 'Transfer',
                        'check' => 'Cek',
                        'credit' => 'Kredit',
                        default => '-',
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('income_source')
                    ->label('Sumber')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn(?string $state) => match ($state) {
                        'pending' => 'Pending',
                        'received' => 'Diterima',
                        default => '-',
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'received' => 'success',
                        'pending' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'received' => 'Diterima',
                    ]),
                Tables\Filters\SelectFilter::make('income_source')
                    ->label('Sumber Pemasukan')
                    ->options([
                        'Bank Mandiri' => 'Bank Mandiri',
                        'Bank BCA' => 'Bank BCA',
                        'Bank BNI' => 'Bank BNI',
                        'Bank BRI' => 'Bank BRI',
                        'Pinjaman Teman' => 'Pinjaman Teman',
                        'Pinjaman Keluarga' => 'Pinjaman Keluarga',
                        'Modal Sendiri' => 'Modal Sendiri',
                        'Investor' => 'Investor',
                        'Koperasi' => 'Koperasi',
                    ])
                    ->searchable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Pemasukan')
                    ->icon('heroicon-o-plus'),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Ubah')
                    ->icon('heroicon-o-pencil-square'),
                DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('income_date', 'desc')
            ->header(fn() => view('filament.resources.project-resource.relation-managers.incomes-summary', [
                'totals' => $this->getTotals(),
            ]))
        ;
    }

    protected function getTotals(): array
    {
        $owner = $this->getOwnerRecord();

        if (!$owner) {
            return [
                'progress' => 0,
                'pencairan' => 0,
                'total' => 0,
            ];
        }

        $incomesQuery = $owner->incomes();

        $progressFromIncomes = (clone $incomesQuery)
            ->where('type', 'progress')
            ->sum('amount') ?? 0;

        $pencairanFromIncomes = (clone $incomesQuery)
            ->where('type', 'pencairan')
            ->sum('amount') ?? 0;

        $totalFromIncomes = (clone $incomesQuery)->sum('amount') ?? 0;

        // Include new tables
        $progressFromNew = $owner->incomeProgresses()->sum('amount') ?? 0;
        $pencairanFromNew = $owner->incomeDisbursements()->sum('amount') ?? 0;

        $progress = $progressFromIncomes + $progressFromNew;
        $pencairan = $pencairanFromIncomes + $pencairanFromNew;
        $total = $totalFromIncomes + $progressFromNew + $pencairanFromNew;

        return [
            'progress' => $progress ?? 0,
            'pencairan' => $pencairan ?? 0,
            'total' => $total ?? 0,
        ];
    }
}
