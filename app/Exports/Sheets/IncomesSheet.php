<?php

namespace App\Exports\Sheets;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class IncomesSheet implements FromCollection, WithTitle, WithHeadings, WithStyles, WithColumnWidths
{
    protected $project;

    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    public function collection()
    {
        $items = $this->project->incomes;

        $data = [];

        foreach ($items as $index => $item) {
            $data[] = [
                $index + 1,
                $item->item_name,
                number_format($item->quantity, 2, ',', '.'),
                $item->unit,
                number_format($item->unit_price, 0, ',', '.'),
                number_format($item->amount, 0, ',', '.'),
                $item->income_date->format('d/m/Y'),
                match ($item->payment_method) {
                    'cash' => 'Tunai',
                    'transfer' => 'Transfer',
                    'check' => 'Cek',
                    'credit' => 'Kredit',
                    default => '-',
                },
                match ($item->status) {
                    'pending' => 'Pending',
                    'received' => 'Diterima',
                    default => '-',
                },
            ];
        }

        // Add total row
        if (count($data) > 0) {
            $total = $items->sum('amount');
            $data[] = ['', '', '', '', 'TOTAL', number_format($total, 0, ',', '.'), '', '', ''];
        }

        return collect($data);
    }

    public function headings(): array
    {
        return ['No', 'Nama Item', 'Qty', 'Satuan', 'Harga Satuan', 'Total', 'Tanggal', 'Metode', 'Status'];
    }

    public function title(): string
    {
        return 'Pemasukan';
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();

        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'E2E8F0']]],
            $lastRow => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FEF3C7']]],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 35,
            'C' => 10,
            'D' => 12,
            'E' => 18,
            'F' => 18,
            'G' => 12,
            'H' => 12,
            'I' => 12,
        ];
    }
}
