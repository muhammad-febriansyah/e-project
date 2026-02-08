<?php

namespace App\Filament\Resources\KasResource\Pages;

use App\Filament\Resources\KasResource;
use App\Models\OfficeExpense;
use App\Models\OfficeIncome;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\RawJs;
use Illuminate\Contracts\Support\Htmlable;

class ListKas extends ListRecords
{
    protected static string $resource = KasResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Kas - Pemasukan Kantor';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_pengeluaran')
                ->label('Lihat Pengeluaran')
                ->icon('heroicon-o-arrow-up-circle')
                ->color('danger')
                ->url(fn() => KasResource::getUrl('pengeluaran')),
            Action::make('create_pemasukan')
                ->label('Tambah Pemasukan')
                ->icon('heroicon-o-plus')
                ->color('success')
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
                ->action(function (array $data): void {
                    $data['created_by'] = auth()->id();
                    OfficeIncome::create($data);
                }),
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
