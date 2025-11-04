<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProjectDetailsExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $project;

    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    public function collection()
    {
        $details = $this->project->projectDetails;
        $data = [];

        // Add project info header
        $data[] = ['DETAIL PROYEK (RAB)', '', '', '', '', ''];
        $data[] = ['Nama Proyek', ': ' . $this->project->project_name, '', '', '', ''];
        $data[] = ['Kode Proyek', ': ' . $this->project->project_code, '', '', '', ''];
        $data[] = ['Klien', ': ' . $this->project->client_name, '', '', '', ''];
        $data[] = ['Nilai Kontrak', ': Rp ' . number_format($this->project->total_value, 0, ',', '.'), '', '', '', ''];
        $data[] = ['', '', '', '', '', '']; // Empty row

        // Add column headers
        $data[] = ['No', 'Item Pekerjaan', 'Qty', 'Satuan', 'Harga Satuan', 'Total'];

        // Add detail items
        foreach ($details as $index => $detail) {
            $data[] = [
                $index + 1,
                $detail->item_name,
                number_format($detail->quantity, 2, ',', '.'),
                $detail->unit,
                'Rp ' . number_format($detail->unit_price, 0, ',', '.'),
                'Rp ' . number_format($detail->total_price, 0, ',', '.'),
            ];
        }

        // Add total row
        if ($details->count() > 0) {
            $total = $details->sum('total_price');
            $data[] = ['', '', '', '', 'TOTAL RAB', 'Rp ' . number_format($total, 0, ',', '.')];
        }

        // Add summary
        $data[] = ['', '', '', '', '', ''];
        $data[] = ['RINGKASAN', '', '', '', '', ''];
        $data[] = ['Jumlah Item Pekerjaan', ': ' . $details->count() . ' item', '', '', '', ''];
        $data[] = ['Total Nilai RAB', ': Rp ' . number_format($details->sum('total_price'), 0, ',', '.'), '', '', '', ''];
        $data[] = ['Nilai Kontrak', ': Rp ' . number_format($this->project->total_value, 0, ',', '.'), '', '', '', ''];
        $selisih = $this->project->total_value - $details->sum('total_price');
        $data[] = ['Selisih', ': Rp ' . number_format($selisih, 0, ',', '.'), '', '', '', ''];

        return collect($data);
    }

    public function headings(): array
    {
        return []; // Headers are added directly in collection() for better control
    }

    public function title(): string
    {
        return 'Detail Proyek';
    }

    public function styles(Worksheet $sheet)
    {
        // Header info styling (row 1 only, no merge)
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getFill()->setFillType('solid')->getStartColor()->setRGB('3B82F6');
        $sheet->getStyle('A1')->getFont()->getColor()->setRGB('FFFFFF');

        // Bold for labels
        $sheet->getStyle('A2:A6')->getFont()->setBold(true);

        // Heading row (row 7 - column headers) - NO BACKGROUND COLOR
        $headingRow = 7;
        $sheet->getStyle($headingRow)->getFont()->setBold(true);

        // Find total row
        $lastDataRow = $sheet->getHighestRow();
        $totalRow = $lastDataRow - 5; // Total is 5 rows before the end (before summary section)

        // Style total row
        $sheet->getStyle($totalRow)->getFont()->setBold(true);
        $sheet->getStyle($totalRow)->getFill()->setFillType('solid')->getStartColor()->setRGB('FEF3C7');

        // Style summary section - NO MERGE
        $summaryStartRow = $lastDataRow - 4;
        $sheet->getStyle('A' . $summaryStartRow)->getFont()->setBold(true);
        $sheet->getStyle('A' . $summaryStartRow)->getFill()->setFillType('solid')->getStartColor()->setRGB('DBEAFE');
        $sheet->getStyle('A' . ($summaryStartRow + 1) . ':A' . $lastDataRow)->getFont()->setBold(true);

        // Add borders to data section
        $dataStartRow = 7;
        $dataEndRow = $totalRow;
        $sheet->getStyle('A' . $dataStartRow . ':F' . $dataEndRow)->getBorders()->getAllBorders()->setBorderStyle('thin');

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,  // Increased for title display
            'B' => 45,
            'C' => 12,
            'D' => 12,
            'E' => 20,
            'F' => 20,
        ];
    }
}
