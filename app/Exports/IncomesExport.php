<?php

namespace App\Exports;

use App\Models\Income;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class IncomesExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths
{
    public function collection()
    {
        $incomes = Income::with('project')->orderBy('income_date', 'desc')->get();
        $data = [];

        // Add header
        $data[] = ['LAPORAN PEMASUKAN', '', '', '', '', '', '', '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', '', '', '', '', '', ''];

        // Add column headers
        $data[] = [
            'No',
            'Proyek',
            'Kode Proyek',
            'Uraian',
            'Deskripsi',
            'Qty',
            'Satuan',
            'Harga Satuan',
            'Total Harga',
            'Tgl Transaksi',
            'Metode Pembayaran',
            'Status',
            'Catatan',
            'File Bukti TF',
        ];

        // Add income items
        foreach ($incomes as $index => $income) {
            $data[] = [
                $index + 1,
                $income->project->project_name ?? '-',
                $income->project->project_code ?? '-',
                $income->item_name,
                $income->description ?? '-',
                number_format($income->quantity, 2, ',', '.'),
                $income->unit,
                'Rp ' . number_format($income->unit_price, 0, ',', '.'),
                'Rp ' . number_format($income->amount, 0, ',', '.'),
                $income->income_date?->format('d/m/Y') ?? '-',
                match ($income->payment_method) {
                    'cash' => 'Tunai',
                    'transfer' => 'Transfer',
                    'check' => 'Cek',
                    'credit' => 'Kredit',
                    default => '-',
                },
                match ($income->status) {
                    'pending' => 'Pending',
                    'received' => 'Diterima',
                    default => '-',
                },
                $income->notes ?? '-',
                $income->file_path ? basename($income->file_path) : 'Tidak ada file',
            ];
        }

        // Add total row
        if ($incomes->count() > 0) {
            $total = $incomes->sum('amount');
            $data[] = ['', '', '', '', '', '', '', '', 'TOTAL', 'Rp ' . number_format($total, 0, ',', '.'), '', '', '', ''];
        }

        // Add summary
        $data[] = ['', '', '', '', '', '', '', '', '', '', '', '', '', ''];
        $data[] = ['RINGKASAN', '', '', '', '', '', '', '', '', '', '', '', '', ''];
        $data[] = ['Total Pemasukan', ': Rp ' . number_format($incomes->sum('amount'), 0, ',', '.'), '', '', '', '', '', '', '', '', '', '', '', ''];
        $data[] = ['Pemasukan Diterima', ': Rp ' . number_format($incomes->where('status', 'received')->sum('amount'), 0, ',', '.'), '', '', '', '', '', '', '', '', '', '', '', ''];
        $data[] = ['Pemasukan Pending', ': Rp ' . number_format($incomes->where('status', 'pending')->sum('amount'), 0, ',', '.'), '', '', '', '', '', '', '', '', '', '', '', ''];
        $data[] = ['Jumlah Transaksi', ': ' . $incomes->count() . ' transaksi', '', '', '', '', '', '', '', '', '', '', '', ''];

        return collect($data);
    }

    public function headings(): array
    {
        return []; // Headers are added directly in collection() for better control
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setRGB('10B981');
        $sheet->getStyle('A1')->getFont()->getColor()->setRGB('FFFFFF');

        // Column headers (row 3) - Bold only, NO background color
        $headingRow = 3;
        $sheet->getStyle($headingRow)->getFont()->setBold(true);

        // Find and style total row
        $lastRow = $sheet->getHighestRow();
        $totalRow = $lastRow - 5;
        $sheet->getStyle($totalRow)->getFont()->setBold(true);
        $sheet->getStyle($totalRow)->getFill()->setFillType('solid')->getStartColor()->setRGB('FEF3C7');

        // Style summary section
        $summaryStartRow = $lastRow - 4;
        $sheet->getStyle('A' . $summaryStartRow)->getFont()->setBold(true);
        $sheet->getStyle('A' . $summaryStartRow)->getFill()->setFillType('solid')->getStartColor()->setRGB('D1FAE5');
        $sheet->getStyle('A' . ($summaryStartRow + 1) . ':A' . $lastRow)->getFont()->setBold(true);

        // Add borders to data section
        if ($totalRow > $headingRow) {
            $sheet->getStyle('A' . $headingRow . ':N' . $totalRow)->getBorders()->getAllBorders()->setBorderStyle('thin');
        }

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,  // No (increased for title display)
            'B' => 25,  // Proyek
            'C' => 15,  // Kode Proyek
            'D' => 30,  // Uraian
            'E' => 35,  // Deskripsi
            'F' => 8,   // Qty
            'G' => 10,  // Satuan
            'H' => 18,  // Harga Satuan
            'I' => 18,  // Total Harga
            'J' => 12,  // Tgl Transaksi
            'K' => 18,  // Metode Pembayaran
            'L' => 12,  // Status
            'M' => 30,  // Catatan
            'N' => 25,  // File Bukti TF
        ];
    }
}
