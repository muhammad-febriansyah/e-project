<?php

namespace App\Filament\Resources\Incomes\RelationManagers;

use App\Exports\IncomeProgressExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction as ActionsViewAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\RawJs;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\ViewAction;
use Filament\Infolists as Infolists;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ProgressRelationManager extends RelationManager
{
    protected static string $relationship = 'incomeProgresses';
    protected static ?string $title = 'Investor';
    protected static ?string $modelLabel = 'Pemasukan Investor';

    /** Ambil hanya digit → integer rupiah (tanpa desimal). */
    private function digits(mixed $value): int
    {
        return (int) preg_replace('/\D+/', '', (string) ($value ?? '0'));
    }

    /** 10000 -> "10.000" */
    private function rupiah(int $value): string
    {
        return number_format($value, 0, ',', '.');
    }

    /** Hitung total = qty × unit_price. */
    private function calculateAmount(Get|callable $get): float
    {
        $unitPrice = (float) str_replace('.', '', ($get('unit_price') ?? '0'));
        $quantity = max(1, (float) ($get('quantity') ?? 1));
        return $unitPrice * $quantity;
    }

    /** Sinkronkan total. */
    private function syncTotal(Set $set, Get $get): void
    {
        $total = $this->calculateAmount($get);
        $set('amount', number_format((int) $total, 0, ',', '.'));
    }

    /** Bersihkan nama file agar aman dipakai di sistem file. */
    private function sanitizeFilename(?string $value): string
    {
        $value = $value ?? 'export';
        $value = preg_replace('/[^A-Za-z0-9_-]+/', '_', $value);
        $value = trim($value, '_');

        return $value === '' ? 'export' : $value;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\TextInput::make('item_name')
                ->label('Nama Item Pemasukan')
                ->placeholder('Contoh: Termin 4 - ...')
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
                ->default(1)
                ->required()
                ->live()
                ->afterStateUpdated(fn($state, Set $set, Get $get) => $this->syncTotal($set, $get))
                ->dehydrateStateUsing(fn($state) => max(1, (float) ($state ?? 1))),

            Forms\Components\TextInput::make('unit')
                ->label('Satuan')
                ->placeholder('m2, m3, unit, ls, dll')
                ->maxLength(50)
                ->required(),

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
                ->afterStateUpdated(fn($state, Set $set, Get $get) => $this->syncTotal($set, $get)),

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
                ]),

            Forms\Components\Select::make('income_source')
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

            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Pending',
                    'received' => 'Diterima',
                ])
                ->default('received')
                ->required(),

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
                Tables\Columns\TextColumn::make('No')
                    ->label('No')
                    ->rowIndex(),

                Tables\Columns\TextColumn::make('income_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('item_name')
                    ->label('Nama Item')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Total')
                    ->sortable()
                    ->alignRight()
                    ->formatStateUsing(fn($state) => 'Rp ' . $this->rupiah((int) $state))
                    ->summarize(
                        Tables\Columns\Summarizers\Sum::make()
                            ->label('Total Investor')
                            ->formatStateUsing(fn($state) => 'Rp ' . $this->rupiah((int) $state))
                    ),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'received' => 'Diterima',
                    ]),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Investor')
                    ->icon('heroicon-o-plus'),
                Action::make('export_progress_excel')
                    ->label('Export Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->visible(fn() => (bool) $this->getOwnerRecord()?->project)
                    ->action(function () {
                        $project = $this->getOwnerRecord()?->project;

                        if (!$project) {
                            Notification::make()
                                ->title('Proyek tidak ditemukan')
                                ->body('Tidak dapat mengekspor investor karena data proyek tidak tersedia.')
                                ->danger()
                                ->send();

                            return null;
                        }

                        $filename = 'Investor_' . $this->sanitizeFilename($project->project_code) . '_' . now()->format('Y-m-d') . '.xlsx';

                        return Excel::download(new IncomeProgressExport($project), $filename);
                    }),
                Action::make('download_progress_pdf')
                    ->label('Download PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('danger')
                    ->visible(fn() => (bool) $this->getOwnerRecord()?->project)
                    ->action(function () {
                        $project = $this->getOwnerRecord()?->project;

                        if (!$project) {
                            Notification::make()
                                ->title('Proyek tidak ditemukan')
                                ->body('Tidak dapat membuat PDF karena data proyek tidak tersedia.')
                                ->danger()
                                ->send();

                            return null;
                        }

                        $progresses = $project->incomeProgresses()
                            ->orderBy('income_date')
                            ->get();

                        $pdf = Pdf::loadView('pdf.income-progress', [
                            'project' => $project,
                            'progresses' => $progresses,
                            'date' => now()->format('d F Y'),
                        ]);

                        $pdf->setPaper('a4', 'landscape');
                        $pdf->setOptions([
                            'defaultFont' => 'DejaVu Sans',
                        ]);

                        $filename = 'Investor_' . $this->sanitizeFilename($project->project_code) . '_' . now()->format('Y-m-d') . '.pdf';

                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, $filename, ['Content-Type' => 'application/pdf']);
                    }),
            ])
            ->recordActions([
                ActionsViewAction::make() // membuka infolist
                    ->label('Lihat')
                    ->icon('heroicon-o-eye'),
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
            ->defaultSort('income_date', 'desc');
    }
}
