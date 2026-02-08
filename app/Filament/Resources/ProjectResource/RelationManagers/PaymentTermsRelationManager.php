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
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Support\RawJs;

class PaymentTermsRelationManager extends RelationManager
{
    protected static string $relationship = 'paymentTerms';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('term_number')
                    ->label('No. Termin')
                    ->numeric()
                    ->minValue(0)
                    ->inputMode('numeric')
                    ->required(),
                Forms\Components\TextInput::make('term_name')
                    ->label('Nama Termin')
                    ->placeholder('Contoh: DP, Progress 50%, Pelunasan')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('percentage')
                    ->label('Persentase (%)')
                    ->numeric()
                    ->inputMode('numeric')
                    ->suffix('%')
                    ->minValue(0)
                    ->maxValue(100)
                    ->required(),
                Forms\Components\TextInput::make('amount')
                    ->label('Jumlah')
                    ->minValue(0)
                    ->inputMode('numeric')
                    ->required()
                    ->mask(RawJs::make("value => {
                        let digits = value.replace(/\\D/g, '');
                        if (!digits) return '';
                        return digits.replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');
                    }"))
                    ->formatStateUsing(fn(?float $state) => $state !== null && $state !== 0 ? number_format((int) $state, 0, ',', '.') : null)
                    ->dehydrateStateUsing(fn(?string $state) => $state !== null && $state !== '' ? (float) str_replace('.', '', $state) : null),
                Forms\Components\DatePicker::make('due_date')
                    ->label('Jatuh Tempo')
                    ->required()
                    ->native(false),
                Forms\Components\DatePicker::make('payment_date')
                    ->label('Tanggal Pembayaran')
                    ->native(false),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Terbayar',
                        'overdue' => 'Terlambat',
                        'cancelled' => 'Dibatalkan',
                    ])
                    ->required()
                    ->native(false),
                Forms\Components\Textarea::make('notes')
                    ->label('Catatan')
                    ->maxLength(65535)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('term_name')
            ->columns([
                Tables\Columns\TextColumn::make('No')->rowIndex(),
                Tables\Columns\TextColumn::make('term_number')
                    ->label('Termin')
                    ->sortable(),
                Tables\Columns\TextColumn::make('term_name')
                    ->label('Nama Termin')
                    ->searchable(),
                Tables\Columns\TextColumn::make('percentage')
                    ->label('Persentase')
                    ->formatStateUsing(fn(?string $state) => $state !== null ? $state . '%' : null)
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Jatuh Tempo')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_date')
                    ->label('Tgl Bayar')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn(?string $state) => match ($state) {
                        'pending' => 'Pending',
                        'paid' => 'Terbayar',
                        'overdue' => 'Terlambat',
                        'cancelled' => 'Dibatalkan',
                        default => '-',
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'overdue' => 'danger',
                        'cancelled' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Terbayar',
                        'overdue' => 'Terlambat',
                        'cancelled' => 'Dibatalkan',
                    ]),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('term_number', 'asc');
    }
}
