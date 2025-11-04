<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Akun')
                    ->description('Data akun pengguna untuk login ke sistem.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->placeholder('Masukkan nama lengkap')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email')
                            ->placeholder('contoh@email.com')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('role')
                            ->label('Role')
                            ->placeholder('Pilih role pengguna')
                            ->options([
                                'admin' => 'Admin',
                                'user' => 'User',
                            ])
                            ->required()
                            ->default('user')
                            ->native(false)
                            ->helperText('Admin: akses penuh | User: akses terbatas')
                            ->columnSpanFull(),
                        TextInput::make('password')
                            ->label('Password')
                            ->placeholder('Minimal 8 karakter')
                            ->password()
                            ->revealable()
                            ->dehydrateStateUsing(fn($state) => filled($state) ? Hash::make($state) : null)
                            ->dehydrated(fn($state) => filled($state))
                            ->required(fn(string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->maxLength(255)
                            ->helperText(
                                fn(string $context): string =>
                                $context === 'edit'
                                    ? 'Kosongkan jika tidak ingin mengubah password'
                                    : 'Minimal 8 karakter'
                            ),
                        TextInput::make('password_confirmation')
                            ->label('Konfirmasi Password')
                            ->placeholder('Ketik ulang password')
                            ->password()
                            ->revealable()
                            ->same('password')
                            ->dehydrated(false)
                            ->required(fn(string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->maxLength(255)
                            ->visible(fn($context) => $context === 'create' || filled(request()->input('data.password'))),
                    ]),

                Section::make('Informasi Kontak')
                    ->description('Data kontak pengguna.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('phone')
                            ->label('No. Telepon')
                            ->placeholder('Contoh: 08123456789')
                            ->tel()
                            ->columnSpan(2)
                            ->maxLength(20),
                        // DateTimePicker::make('email_verified_at')
                        //     ->label('Email Terverifikasi')
                        //     ->native(false)
                        //     ->displayFormat('d M Y H:i')
                        //     ->helperText('Tanggal email diverifikasi')
                        //     ->disabled(),
                        Textarea::make('address')
                            ->label('Alamat')
                            ->placeholder('Masukkan alamat lengkap')
                            ->maxLength(500)
                            ->columnSpanFull()
                            ->rows(3),
                    ]),
            ]);
    }
}
