<?php

namespace App\Filament\Resources\KasResource\Pages;

use App\Filament\Resources\KasResource;
use App\Models\OfficeExpense;
use App\Models\OfficeIncome;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\RawJs;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;

class ListPengeluaran extends ListRecords
{
    protected static string $resource = KasResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Pengeluaran Kantor';
    }

    protected function getTableQuery(): ?Builder
    {
        $query = OfficeExpense::query();

        // Karyawan only sees their own data
        if (!auth()->user()->isAdmin()) {
            $query->where('created_by', auth()->id());
        }

        return $query;
    }

    public function table(Table $table): Table
    {
        $query = OfficeExpense::query();

        // Karyawan only sees their own data
        if (!auth()->user()->isAdmin()) {
            $query->where('created_by', auth()->id());
        }

        return $table
            ->query($query)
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
                    ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()
                        ->formatStateUsing(fn($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                        ->label('Total Pengeluaran')),
                Tables\Columns\TextColumn::make('notes')
                    ->label('Keterangan')
                    ->limit(50)
                    ->toggleable(),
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
            ->headerActions([
                CreateAction::make()
                    ->label('Tambah Pengeluaran')
                    ->form([
                        Forms\Components\DatePicker::make('date')
                            ->label('Tanggal')
                            ->required()
                            ->native(false)
                            ->default(now()),
                        Forms\Components\TextInput::make('description')
                            ->label('Uraian')
                            ->placeholder('Masukkan uraian')
                            ->required()
                            ->maxLength(255),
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
                            ->maxLength(65535),
                    ])
                    ->using(function (array $data): OfficeExpense {
                        $data['created_by'] = auth()->id();
                        return OfficeExpense::create($data);
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->form([
                        Forms\Components\DatePicker::make('date')
                            ->label('Tanggal')
                            ->required()
                            ->native(false),
                        Forms\Components\TextInput::make('description')
                            ->label('Uraian')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('amount')
                            ->label('Nilai')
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
                            ->maxLength(65535),
                    ]),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('date', 'desc');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_pemasukan')
                ->label('Lihat Pemasukan')
                ->icon('heroicon-o-arrow-down-circle')
                ->color('success')
                ->url(fn() => KasResource::getUrl('index')),
            Action::make('export_pdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->form([
                    Forms\Components\Select::make('month')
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
                        ->required()
                        ->default(now()->format('m')),
                    Forms\Components\Select::make('year')
                        ->label('Tahun')
                        ->options(function () {
                            $currentYear = now()->year;
                            $years = [];
                            for ($i = $currentYear - 5; $i <= $currentYear + 1; $i++) {
                                $years[$i] = (string) $i;
                            }
                            return $years;
                        })
                        ->required()
                        ->default(now()->year),
                ])
                ->action(function (array $data) {
                    $month = $data['month'];
                    $year = $data['year'];

                    $incomes = OfficeIncome::whereMonth('date', $month)
                        ->whereYear('date', $year)
                        ->orderBy('date')
                        ->get();

                    $expenses = OfficeExpense::whereMonth('date', $month)
                        ->whereYear('date', $year)
                        ->orderBy('date')
                        ->get();

                    $monthNames = [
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
                    ];

                    $pdf = Pdf::loadView('pdf.kas-report', [
                        'incomes' => $incomes,
                        'expenses' => $expenses,
                        'month' => $monthNames[$month],
                        'year' => $year,
                        'date' => now()->format('d F Y'),
                    ]);

                    $pdf->setPaper('a4', 'portrait');
                    $pdf->setOptions(['defaultFont' => 'DejaVu Sans']);

                    $filename = 'Kas_' . $monthNames[$month] . '_' . $year . '.pdf';

                    return response()->streamDownload(function () use ($pdf) {
                        echo $pdf->output();
                    }, $filename, ['Content-Type' => 'application/pdf']);
                }),
        ];
    }
}
