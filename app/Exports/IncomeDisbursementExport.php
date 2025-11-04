<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class IncomeDisbursementExport implements FromCollection, WithStyles, WithColumnWidths, WithTitle
{
    protected int $disbursementCount = 0;
    protected int $summaryLinesCount = 0;
    protected int $headerRows = 5;

    public function __construct(protected Project $project)
    {
    }

    public function collection()
    {
        $disbursements = $this->project
            ->incomeDisbursements()
            ->orderBy('income_date')
            ->get();

        $this->disbursementCount = $disbursements->count();

        $totalAmount = (int) $disbursements->sum('amount');
        $receivedAmount = (int) $disbursements->where('status', 'received')->sum('amount');
        $pendingAmount = $totalAmount - $receivedAmount;
        $lastDate = $disbursements->max('income_date');

        $data = [];

        // Header
        $data[] = ['PENCAIRAN PROYEK', '', '', '', '', '', '', '', ''];
        $data[] = ['Nama Proyek', ': ' . $this->project->project_name, '', '', '', '', '', '', ''];
        $data[] = ['Kode Proyek', ': ' . $this->project->project_code, '', '', '', '', '', '', ''];
        $data[] = ['Total Pencairan', ': Rp ' . number_format($totalAmount, 0, ',', '.'), '', '', '', '', '', '', ''];
        $data[] = ['', '', '', '', '', '', '', '', ''];

        // Heading row
        $data[] = $this->headingRow();

        foreach ($disbursements as $index => $disbursement) {
            $data[] = [
                $index + 1,
                $disbursement->item_name,
                number_format((float) $disbursement->quantity, 2, ',', '.'),
                $disbursement->unit ?? '-',
                'Rp ' . number_format((float) $disbursement->unit_price, 0, ',', '.'),
                'Rp ' . number_format((float) $disbursement->amount, 0, ',', '.'),
                $disbursement->income_date?->format('d/m/Y') ?? '-',
                $disbursement->status === 'received' ? 'Diterima' : 'Pending',
                $disbursement->file_path ? basename($disbursement->file_path) : 'Tidak ada file',
            ];
        }

        $data[] = ['', '', '', '', 'TOTAL', 'Rp ' . number_format($totalAmount, 0, ',', '.'), '', '', ''];

        $summaryRows = [
            ['RINGKASAN', '', '', '', '', '', '', '', ''],
            ['Jumlah Pencairan', ': ' . $this->disbursementCount . ' item', '', '', '', '', '', '', ''],
            ['Total Diterima', ': Rp ' . number_format($receivedAmount, 0, ',', '.'), '', '', '', '', '', '', ''],
            ['Total Pending', ': Rp ' . number_format($pendingAmount, 0, ',', '.'), '', '', '', '', '', '', ''],
        ];

        if ($lastDate) {
            $summaryRows[] = ['Pencairan Terakhir', ': ' . $lastDate->format('d/m/Y'), '', '', '', '', '', '', ''];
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
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setRGB('3B82F6');
        $sheet->getStyle('A1')->getFont()->getColor()->setRGB('FFFFFF');

        $sheet->getStyle('A2:A4')->getFont()->setBold(true);

        $headingRow = $this->headerRows + 1;
        $sheet->getStyle('A' . $headingRow . ':I' . $headingRow)->getFont()->setBold(true);

        $totalRow = $headingRow + $this->disbursementCount + 1;
        $sheet->getStyle('A' . $totalRow . ':I' . $totalRow)->getFont()->setBold(true);
        $sheet->getStyle('A' . $totalRow . ':I' . $totalRow)->getFill()->setFillType('solid')->getStartColor()->setRGB('FEF3C7');

        $summaryHeadingRow = $totalRow + 2;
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
        return 'Pencairan';
    }
}
