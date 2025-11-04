<?php

namespace App\Exports;

use App\Models\ProjectProfitLoss;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class ProjectProfitLossExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected $query;

    public function __construct($query = null)
    {
        $this->query = $query;
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        if ($this->query) {
            return $this->query->with('project')->get();
        }

        return ProjectProfitLoss::with('project')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'Kode Proyek',
            'Nama Proyek',
            'Klien',
            'Status Proyek',
            'Total Pendapatan',
            'Total Pengeluaran',
            'Laba Kotor',
            'Margin Laba (%)',
            'Tanggal Perhitungan',
        ];
    }

    /**
     * @param mixed $profitLoss
     * @return array
     */
    public function map($profitLoss): array
    {
        static $index = 0;
        $index++;

        $status = match ($profitLoss->project?->status) {
            'draft' => 'Draf',
            'active' => 'Aktif',
            'on_hold' => 'Ditunda',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => '-',
        };

        return [
            $index,
            $profitLoss->project?->project_code ?? '-',
            $profitLoss->project?->project_name ?? '-',
            $profitLoss->project?->client_name ?? '-',
            $status,
            $profitLoss->total_revenue,
            $profitLoss->total_expenses,
            $profitLoss->gross_profit,
            $profitLoss->profit_margin ? number_format((float) $profitLoss->profit_margin, 2) : '0',
            $profitLoss->calculated_at ? $profitLoss->calculated_at->format('d/m/Y H:i') : '-',
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F46E5']
                ],
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ]
            ],
        ];
    }

    /**
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 15,  // Kode Proyek
            'C' => 35,  // Nama Proyek
            'D' => 25,  // Klien
            'E' => 15,  // Status
            'F' => 18,  // Pendapatan
            'G' => 18,  // Pengeluaran
            'H' => 18,  // Laba Kotor
            'I' => 15,  // Margin
            'J' => 18,  // Tanggal
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Laporan Laba Rugi';
    }
}
