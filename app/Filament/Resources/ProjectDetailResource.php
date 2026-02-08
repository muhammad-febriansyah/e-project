<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectDetailResource\Pages;
use App\Models\ProjectDetail;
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

class ProjectDetailResource extends Resource
{
    protected static ?string $model = ProjectDetail::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-list-bullet';

    protected static UnitEnum|string|null $navigationGroup = 'Main Menu';

    protected static ?string $navigationLabel = 'Detail Pekerjaan';

    protected static ?string $modelLabel = 'Detail Pekerjaan';

    protected static ?string $pluralModelLabel = 'Detail Pekerjaan';

    public static function canAccess(): bool
    {
        return false;
    }
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Rincian Proyek')
                    ->description('Catat komponen pekerjaan dan biaya pendukung secara rinci.')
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
                        Forms\Components\TextInput::make('item_name')
                            ->label('Nama Item')
                            ->placeholder('Masukkan nama item pekerjaan')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->placeholder('Tuliskan rincian item (opsional)')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('quantity')
                            ->label('Jumlah')
                            ->placeholder('Masukkan jumlah')
                            ->numeric()
                            ->minValue(0)
                            ->inputMode('numeric')
                            ->required()
                            ->default(1),
                        Forms\Components\TextInput::make('unit')
                            ->label('Satuan')
                            ->placeholder('Masukkan satuan (opsional)')
                            ->maxLength(50),
                        Forms\Components\TextInput::make('unit_price')
                            ->label('Harga Satuan')
                            ->placeholder('Masukkan harga satuan')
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
                        Forms\Components\TextInput::make('total_price')
                            ->label('Total Harga')
                            ->placeholder('Masukkan total harga')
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
                Tables\Columns\TextColumn::make('item_name')
                    ->label('Nama Item')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Jumlah')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('unit')
                    ->label('Satuan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('unit_price')
                    ->label('Harga Satuan')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total Harga')
                    ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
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
            'index' => Pages\ListProjectDetails::route('/'),
            'create' => Pages\CreateProjectDetail::route('/create'),
            'edit' => Pages\EditProjectDetail::route('/{record}/edit'),
        ];
    }
}
