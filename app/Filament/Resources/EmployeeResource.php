<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmployeeResource\Pages;
use App\Models\Employee;
use BackedEnum;
use Filament\Actions;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Illuminate\Support\Str;
use UnitEnum;

class EmployeeResource extends Resource
{
    protected static ?string $model = Employee::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-identification';

    protected static UnitEnum|string|null $navigationGroup = 'Main Menu';

    protected static ?string $navigationLabel = 'Karyawan';

    protected static ?string $modelLabel = 'Karyawan';

    protected static ?string $pluralModelLabel = 'Karyawan';

    protected static ?int $navigationSort = 40;

    // Both admin and karyawan can see this menu
    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function canViewAny(): bool
    {
        return true;
    }

    // Only admin can create new employees
    public static function canCreate(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    // Only admin can edit employees
    public static function canEdit($record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    // Only admin can delete employees
    public static function canDelete($record): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Data Karyawan')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('nik')
                            ->label('NIK')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('phone')
                            ->label('No HP')
                            ->tel()
                            ->maxLength(50),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('address')
                            ->label('Alamat')
                            ->columnSpanFull()
                            ->rows(3),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'aktif' => 'Aktif',
                                'tidak' => 'Tidak Aktif',
                            ])
                            ->default('aktif')
                            ->native(false),
                        Forms\Components\Select::make('projects')
                            ->label('Proyek (boleh lebih dari satu)')
                            ->relationship('projects', 'project_name')
                            ->multiple()
                            ->searchable()
                            ->preload(),
                    ]),
                Section::make('Dokumen')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Forms\Components\FileUpload::make('ktp_file')
                            ->label('File KTP')
                            ->disk('public')
                            ->directory('karyawan/ktp')
                            ->openable()
                            ->downloadable(),
                        Forms\Components\FileUpload::make('photo')
                            ->label('Foto')
                            ->image()
                            ->disk('public')
                            ->directory('karyawan/foto')
                            ->imageEditor(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('No')->rowIndex(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('No HP')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn(?string $state) => match ($state) {
                        'aktif' => 'Aktif',
                        'tidak' => 'Tidak Aktif',
                        default => '-',
                    })
                    ->badge()
                    ->color(fn(?string $state) => $state === 'aktif' ? 'success' : 'gray')
                    ->sortable(),
                Tables\Columns\TagsColumn::make('projects.project_name')
                    ->label('Proyek')
                    ->searchable()
                    ->limitList(4)
                    ->expandableLimitedList()
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'tidak' => 'Tidak Aktif',
                    ]),
                Tables\Filters\SelectFilter::make('projects')
                    ->label('Proyek')
                    ->relationship('projects', 'project_name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->color('success'),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Data Karyawan')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')->label('Nama'),
                        TextEntry::make('nik')->label('NIK')->placeholder('-'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn(?string $state) => match ($state) {
                                'aktif' => 'Aktif',
                                'tidak' => 'Tidak Aktif',
                                default => '-',
                            })
                            ->color(fn(?string $state) => $state === 'aktif' ? 'success' : 'gray'),
                        TextEntry::make('projects_list')
                            ->label('Proyek')
                            ->state(fn($record) => $record->projects->pluck('project_name')->all())
                            ->badge()
                            ->limitList(6)
                            ->expandableLimitedList()
                            ->placeholder('-'),
                        TextEntry::make('phone')->label('No HP')->placeholder('-'),
                        TextEntry::make('email')->label('Email')->placeholder('-'),
                    ]),
                Section::make('Alamat')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('address')->label('Alamat')->placeholder('-')->columnSpanFull(),
                    ]),
                Section::make('Dokumen')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('ktp_file')
                            ->label('KTP')
                            ->disk('public')
                            ->visible(fn($state) => $state && preg_match('/\.(png|jpe?g|webp|gif)$/i', $state)),
                        TextEntry::make('ktp_file_link')
                            ->label('File KTP')
                            ->state(fn($record) => $record->ktp_file ? basename($record->ktp_file) : null)
                            ->placeholder('-')
                            ->url(fn($record) => $record->ktp_file ? asset('storage/' . ltrim($record->ktp_file, '/')) : null)
                            ->openUrlInNewTab()
                            ->visible(fn($record) => !$record->ktp_file || !preg_match('/\.(png|jpe?g|webp|gif)$/i', $record->ktp_file)),
                        ImageEntry::make('photo')
                            ->label('Foto')
                            ->disk('public'),
                    ]),
                Section::make('Informasi Sistem')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('created_at')->label('Dibuat')->dateTime('d M Y H:i'),
                        TextEntry::make('updated_at')->label('Diperbarui')->dateTime('d M Y H:i'),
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
            'index' => Pages\ListEmployees::route('/'),
            'create' => Pages\CreateEmployee::route('/create'),
            'edit' => Pages\EditEmployee::route('/{record}/edit'),
            'view' => Pages\ViewEmployee::route('/{record}'),
        ];
    }
}
