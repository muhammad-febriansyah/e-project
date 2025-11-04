<?php

namespace App\Filament\Resources\Incomes\Schemas;

use App\Support\IncomeTotals;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;
use Illuminate\Database\Eloquent\Model;

class IncomeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Proyek')
                    ->description('Pilih proyek terkait pemasukan ini.')
                    ->columnSpanFull()
                    ->schema([
                        Select::make('project_id')
                            ->label('Proyek')
                            ->placeholder('Pilih proyek')
                            ->relationship('project', 'project_name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpanFull(),
                        ViewField::make('project_income_summary')
                            ->view('filament.forms.components.project-income-summary')
                            ->columnSpanFull()
                            ->viewData(function (Get $get, ?Model $record): array {
                                $projectId = $get('project_id') ?? $record?->project_id;
                                $totals = IncomeTotals::forProject($projectId);

                                return [
                                    'totals' => $totals,
                                    'hasProject' => filled($projectId),
                                ];
                            }),
                        // Select::make('type')
                        //     ->label('Jenis Pemasukan')
                        //     ->options([
                        //         'progress' => 'Progress',
                        //         'pencairan' => 'Pencairan Project',
                        //     ])
                        //     ->default('progress')
                        //     ->native(false)
                        //     ->required(),
                    ]),

                // Section::make('Detail Pemasukan')
                //     ->description('Lengkapi informasi detail pemasukan.')
                //     ->columnSpanFull()
                //     ->columns(2)
                //     ->schema([
                //         TextInput::make('item_name')
                //             ->label('Nama Item Pemasukan')
                //             ->placeholder('Contoh: Termin 1, Pembayaran Progress, dll')
                //             ->required()
                //             ->maxLength(255)
                //             ->columnSpanFull(),
                //         Textarea::make('description')
                //             ->label('Deskripsi')
                //             ->placeholder('Deskripsi detail pemasukan')
                //             ->maxLength(65535)
                //             ->columnSpanFull(),
                //         TextInput::make('quantity')
                //             ->label('Kuantitas')
                //             ->numeric()
                //             ->inputMode('decimal')
                //             ->required()
                //             ->reactive()
                //             ->afterStateUpdated(function ($state, callable $set, callable $get): void {
                //                 $normalizeMoney = static function ($value): float {
                //                     if ($value === null) return 0.0;
                //                     $v = (string) $value;
                //                     $v = preg_replace('/\s+/', '', $v);
                //                     $v = str_replace(['Rp','rp','IDR','idr'], '', $v);
                //                     $v = preg_replace('/[^0-9\.,]/', '', $v);
                //                     $lastDot = strrpos($v, '.');
                //                     $lastComma = strrpos($v, ',');
                //                     $sepPos = max($lastDot === false ? -1 : $lastDot, $lastComma === false ? -1 : $lastComma);
                //                     if ($sepPos >= 0) {
                //                         $sep = $v[$sepPos];
                //                         $fraction = substr($v, $sepPos + 1);
                //                         if ($fraction !== '' && strlen($fraction) <= 2) {
                //                             $thousandSep = $sep === '.' ? ',' : '.';
                //                             $v = str_replace($thousandSep, '', $v);
                //                             $v = preg_replace('/[^0-9' . preg_quote($sep, '/') . ']/', '', $v);
                //                             $v = str_replace($sep, '.', $v);
                //                             return $v === '' ? 0.0 : (float) $v;
                //                         }
                //                     }
                //                     $v = preg_replace('/[^0-9]/', '', $v);
                //                     return $v === '' ? 0.0 : (float) $v;
                //                 };
                //                 $unitPrice = $normalizeMoney($get('unit_price'));
                //                 $quantity = $normalizeMoney($state);
                //                 $set('amount', $unitPrice * $quantity);
                //             }),

                //         TextInput::make('unit')
                //             ->label('Satuan')
                //             ->placeholder('m2, m3, unit, ls, dll')
                //             ->maxLength(50)
                //             ->required(),
                //         TextInput::make('unit_price')
                //             ->label('Harga Satuan')
                //             ->prefix('Rp')
                //             ->mask(RawJs::make('$money($input)'))
                //             ->stripCharacters([',', '.'])
                //             ->numeric()
                //             ->required()
                //             ->reactive()
                //             ->afterStateUpdated(function ($state, callable $set, callable $get): void {
                //                 $unit = (float) preg_replace('/[^0-9]/', '', (string) ($state ?? '0'));
                //                 $qty = (float) ($get('quantity') ?? 0);
                //                 $set('amount', $unit * $qty);
                //             }),

                //         TextInput::make('amount')
                //             ->label('Total Pemasukan')
                //             ->prefix('Rp')
                //             ->mask(RawJs::make('$money($input)'))
                //             ->stripCharacters([',', '.'])
                //             ->numeric()
                //             ->required()
                //             ->readOnly(),
                //     ]),

                // Section::make('Sumber & Pembayaran')
                //     ->description('Tentukan sumber pemasukan dan metode pembayaran.')
                //     ->columnSpanFull()
                //     ->columns(2)
                //     ->schema([
                //         DatePicker::make('income_date')
                //             ->label('Tanggal Pemasukan')
                //             ->required()
                //             ->native(false)
                //             ->default(now()),
                //         Select::make('payment_method')
                //             ->label('Metode Pembayaran')
                //             ->placeholder('Pilih metode pembayaran')
                //             ->options([
                //                 'cash' => 'Tunai',
                //                 'transfer' => 'Transfer',
                //                 'check' => 'Cek',
                //                 'credit' => 'Kredit',
                //             ])
                //             ->native(false),
                //         Select::make('income_source')
                //             ->label('Sumber Pemasukan')
                //             ->placeholder('Pilih atau ketik sumber pemasukan')
                //             ->options([
                //                 'Bank Mandiri' => 'Bank Mandiri',
                //                 'Bank BCA' => 'Bank BCA',
                //                 'Bank BNI' => 'Bank BNI',
                //                 'Bank BRI' => 'Bank BRI',
                //                 'Pinjaman Teman' => 'Pinjaman Teman',
                //                 'Pinjaman Keluarga' => 'Pinjaman Keluarga',
                //                 'Modal Sendiri' => 'Modal Sendiri',
                //                 'Investor' => 'Investor',
                //                 'Koperasi' => 'Koperasi',
                //             ])
                //             ->searchable()
                //             ->createOptionForm([
                //                 TextInput::make('value')
                //                     ->label('Nama Sumber Pemasukan')
                //                     ->placeholder('Contoh: Bank Syariah Indonesia, Pinjaman Pak Budi')
                //                     ->required(),
                //             ])
                //             ->createOptionUsing(function ($data) {
                //                 return $data['value'];
                //             })
                //             ->native(false)
                //             ->columnSpanFull(),
                //         Select::make('status')
                //             ->label('Status')
                //             ->placeholder('Pilih status pemasukan')
                //             ->options([
                //                 'pending' => 'Pending',
                //                 'received' => 'Diterima',
                //             ])
                //             ->required()
                //             ->default('received')
                //             ->native(false),
                //     ]),

                // Section::make('Dokumen & Catatan')
                //     ->description('Upload dokumen pendukung dan tambahkan catatan.')
                //     ->columnSpanFull()
                //     ->schema([
                //         FileUpload::make('file_path')
                //             ->label('Upload File (Opsional)')
                //             ->disk('public')
                //             ->directory('income-files')
                //             ->acceptedFileTypes(['application/pdf', 'image/*'])
                //             ->maxSize(5120)
                //             ->columnSpanFull(),
                //         Textarea::make('notes')
                //             ->label('Catatan')
                //             ->placeholder('Tambahkan catatan jika diperlukan')
                //             ->maxLength(65535)
                //             ->columnSpanFull(),
                //     ]),
            ]);
    }
}
