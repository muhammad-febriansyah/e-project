<?php

namespace App\Exports\Sheets;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProjectInfoSheet implements FromCollection, WithTitle, WithHeadings, WithStyles
{
    protected $project;

    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    public function collection()
    {
        return collect([
            [
                'Kode Proyek',
                $this->project->project_code,
            ],
            [
                'Nama Proyek',
                $this->project->project_name,
            ],
            [
                'Nama Klien',
                $this->project->client_name,
            ],
            [
                'Status',
                match ($this->project->status) {
                    'draft' => 'Draf',
                    'active' => 'Aktif',
                    'on_hold' => 'Ditunda',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    default => '-',
                },
            ],
            [
                'Tanggal Mulai',
                $this->project->start_date->format('d/m/Y'),
            ],
            [
                'Tanggal Selesai',
                $this->project->end_date->format('d/m/Y'),
            ],
            [
                'Durasi (Hari)',
                $this->project->duration_days,
            ],
            [
                'Nilai Kontrak',
                'Rp ' . number_format($this->project->total_value, 0, ',', '.'),
            ],
            [
                'Deskripsi',
                $this->project->description ?? '-',
            ],
        ]);
    }

    public function headings(): array
    {
        return ['Field', 'Value'];
    }

    public function title(): string
    {
        return 'Info Proyek';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A' => ['font' => ['bold' => true]],
        ];
    }
}
