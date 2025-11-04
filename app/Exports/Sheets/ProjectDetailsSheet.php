<?php

namespace App\Exports\Sheets;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProjectDetailsSheet implements FromCollection, WithTitle, WithHeadings, WithStyles, WithColumnWidths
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

        foreach ($details as $index => $detail) {
            $data[] = [
                $index + 1,
                $detail->item_name,
                number_format($detail->quantity, 2, ',', '.'),
                $detail->unit,
                number_format($detail->unit_price, 0, ',', '.'),
                number_format($detail->total_price, 0, ',', '.'),
            ];
        }

        // Add total row
        if (count($data) > 0) {
            $total = $details->sum('total_price');
            $data[] = ['', '', '', '', 'TOTAL', number_format($total, 0, ',', '.')];
        }

        return collect($data);
    }

    public function headings(): array
    {
        return ['No', 'Item Pekerjaan', 'Qty', 'Satuan', 'Harga Satuan', 'Total'];
    }

    public function title(): string
    {
        return 'Project Details (RAB)';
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
            'B' => 40,
            'C' => 10,
            'D' => 12,
            'E' => 18,
            'F' => 18,
        ];
    }
}
