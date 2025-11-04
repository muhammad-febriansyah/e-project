<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AlatKerjaExpensesExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $project;

    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    public function collection()
    {
        $expenses = $this->project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Alat Kerja'))->get();
        $data = [];

        $data[] = ['PENGELUARAN ALAT KERJA', '', '', '', '', '', '', '', ''];
        $data[] = ['Nama Proyek', ': ' . $this->project->project_name, '', '', '', '', '', '', ''];
        $data[] = ['Kode Proyek', ': ' . $this->project->project_code, '', '', '', '', '', '', ''];
        $data[] = ['Klien', ': ' . $this->project->client_name, '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];

        // Add column headers
        $data[] = ['No', 'Uraian', 'Qty', 'Satuan', 'Harga Satuan', 'Total Harga', 'Tgl Transaksi', 'Vendor', 'File Bukti TF'];

        foreach ($expenses as $index => $expense) {
            $data[] = [
                $index + 1,
                $expense->item_name,
                number_format($expense->quantity, 2, ',', '.'),
                $expense->unit,
                'Rp ' . number_format($expense->unit_price, 0, ',', '.'),
                'Rp ' . number_format($expense->amount, 0, ',', '.'),
                $expense->expense_date->format('d/m/Y'),
                $expense->vendor_name ?? '-',
                $expense->file_path ? basename($expense->file_path) : 'Tidak ada file',
            ];
        }

        if ($expenses->count() > 0) {
            $total = $expenses->sum('amount');
            $data[] = ['', '', '', '', '', 'TOTAL', 'Rp ' . number_format($total, 0, ',', '.'), '', ''];
        }

        $data[] = ['', '', '', '', '', '', '', '', ''];
        $data[] = ['RINGKASAN', '', '', '', '', '', '', '', ''];
        $data[] = ['Jumlah Item', ': ' . $expenses->count() . ' item', '', '', '', '', '', '', ''];
        $data[] = ['Total Pengeluaran Alat Kerja', ': Rp ' . number_format($expenses->sum('amount'), 0, ',', '.'), '', '', '', '', '', '', ''];

        return collect($data);
    }

    public function headings(): array
    {
        return []; // Headers are added directly in collection() for better control
    }

    public function title(): string
    {
        return 'Alat Kerja';
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setRGB('3B82F6');
        $sheet->getStyle('A1')->getFont()->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A2:A4')->getFont()->setBold(true);

        $headingRow = 6;
        $sheet->getStyle($headingRow)->getFont()->setBold(true);

        $lastRow = $sheet->getHighestRow();
        $totalRow = $lastRow - 3;
        $sheet->getStyle($totalRow)->getFont()->setBold(true);
        $sheet->getStyle($totalRow)->getFill()->setFillType('solid')->getStartColor()->setRGB('FEF3C7');

        $summaryStartRow = $lastRow - 2;
        $sheet->getStyle('A' . $summaryStartRow)->getFont()->setBold(true);
        $sheet->getStyle('A' . $summaryStartRow)->getFill()->setFillType('solid')->getStartColor()->setRGB('DBEAFE');
        $sheet->getStyle('A' . ($summaryStartRow + 1) . ':A' . $lastRow)->getFont()->setBold(true);

        if ($totalRow > $headingRow) {
            $sheet->getStyle('A' . $headingRow . ':I' . $totalRow)->getBorders()->getAllBorders()->setBorderStyle('thin');
        }

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 35,  // Increased for title display
            'B' => 35,
            'C' => 10,
            'D' => 10,
            'E' => 18,
            'F' => 18,
            'G' => 12,
            'H' => 20,
            'I' => 25,
        ];
    }
}
