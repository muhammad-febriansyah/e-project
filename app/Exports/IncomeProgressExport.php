<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class IncomeProgressExport implements FromCollection, WithStyles, WithColumnWidths, WithTitle
{
    protected int $progressCount = 0;
    protected int $summaryLinesCount = 0;
    protected int $headerRows = 5;

    public function __construct(protected Project $project)
    {
    }

    public function collection()
    {
        $progresses = $this->project
            ->incomeProgresses()
            ->orderBy('income_date')
            ->get();

        $this->progressCount = $progresses->count();

        $totalAmount = (int) $progresses->sum('amount');
        $receivedAmount = (int) $progresses->where('status', 'received')->sum('amount');
        $pendingAmount = $totalAmount - $receivedAmount;
        $lastDate = $progresses->max('income_date');

        $data = [];

        // Header information
        $data[] = ['PROGRESS PEMASUKAN PROYEK', '', '', '', '', '', '', '', ''];
        $data[] = ['Nama Proyek', ': ' . $this->project->project_name, '', '', '', '', '', '', ''];
        $data[] = ['Kode Proyek', ': ' . $this->project->project_code, '', '', '', '', '', '', ''];
        $data[] = ['Total Progress', ': Rp ' . number_format($totalAmount, 0, ',', '.'), '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];

        // Heading row
        $data[] = $this->headingRow();

        // Detail rows
        foreach ($progresses as $index => $progress) {
            $data[] = [
                $index + 1,
                $progress->item_name,
                number_format((float) $progress->quantity, 2, ',', '.'),
                $progress->unit ?? '-',
                'Rp ' . number_format((float) $progress->unit_price, 0, ',', '.'),
                'Rp ' . number_format((float) $progress->amount, 0, ',', '.'),
                $progress->income_date?->format('d/m/Y') ?? '-',
                $progress->status === 'received' ? 'Diterima' : 'Pending',
                $progress->file_path ? basename($progress->file_path) : 'Tidak ada file',
            ];
        }

        // Total row
        $data[] = ['', '', '', '', 'TOTAL', 'Rp ' . number_format($totalAmount, 0, ',', '.'), '', '', ''];

        // Summary section
        $summaryRows = [
            ['RINGKASAN', '', '', '', '', '', '', '', ''],
            ['Jumlah Progress', ': ' . $this->progressCount . ' item', '', '', '', '', '', '', ''],
            ['Total Diterima', ': Rp ' . number_format($receivedAmount, 0, ',', '.'), '', '', '', '', '', '', ''],
            ['Total Pending', ': Rp ' . number_format($pendingAmount, 0, ',', '.'), '', '', '', '', '', '', ''],
        ];

        if ($lastDate) {
            $summaryRows[] = ['Progress Terakhir', ': ' . $lastDate->format('d/m/Y'), '', '', '', '', '', '', ''];
        }

        $this->summaryLinesCount = count($summaryRows);

        $data[] = ['', '', '', '', '', '', '', '', ''];
        foreach ($summaryRows as $row) {
            $data[] = $row;
        }

        return collect($data);
    }

    protected function headingRow(): array
    {
        return [
            'No',
            'Uraian',
            'Qty',
            'Satuan',
            'Harga Satuan',
            'Total Harga',
            'Tgl Transaksi',
            'Status',
            'File Bukti TF',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Title header
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setRGB('3B82F6');
        $sheet->getStyle('A1')->getFont()->getColor()->setRGB('FFFFFF');

        // Label columns in header
        $sheet->getStyle('A2:A4')->getFont()->setBold(true);

        $headingRow = $this->headerRows + 1; // Row containing the heading labels
        $sheet->getStyle('A' . $headingRow . ':I' . $headingRow)->getFont()->setBold(true);

        $totalRow = $headingRow + $this->progressCount + 1;
        $sheet->getStyle('A' . $totalRow . ':I' . $totalRow)->getFont()->setBold(true);
        $sheet->getStyle('A' . $totalRow . ':I' . $totalRow)->getFill()->setFillType('solid')->getStartColor()->setRGB('FEF3C7');

        $summaryHeadingRow = $totalRow + 2; // Skip blank row
        $summaryEndRow = $summaryHeadingRow + $this->summaryLinesCount - 1;

        if ($this->summaryLinesCount > 0) {
            $sheet->getStyle('A' . $summaryHeadingRow)->getFont()->setBold(true);
            $sheet->getStyle('A' . $summaryHeadingRow)->getFill()->setFillType('solid')->getStartColor()->setRGB('DBEAFE');

            for ($row = $summaryHeadingRow + 1; $row <= $summaryEndRow; $row++) {
                $sheet->getStyle('A' . $row)->getFont()->setBold(true);
            }
        }

        // Add borders to heading row and data section
        $dataStartRow = $headingRow;  // Include heading row
        $dataEndRow = $totalRow;      // Include total row

        if ($dataEndRow >= $dataStartRow) {
            $sheet->getStyle('A' . $dataStartRow . ':I' . $dataEndRow)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle('thin');
        }

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 35,  // Increased for title display
            'B' => 40,
            'C' => 12,
            'D' => 12,
            'E' => 18,
            'F' => 18,
            'G' => 15,
            'H' => 16,
            'I' => 25,
        ];
    }

    public function title(): string
    {
        return 'Progress';
    }
}
