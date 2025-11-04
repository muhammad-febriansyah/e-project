<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProjectsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $projects;

    public function __construct($projects = null)
    {
        $this->projects = $projects;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        if ($this->projects) {
            return $this->projects;
        }

        return Project::with(['paymentTerms', 'expenses', 'incomes'])->get();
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
            'Nama Klien',
            'Status',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Durasi (Hari)',
            'Nilai Kontrak',
            'Total Termin Pembayaran',
            'Total Pengeluaran',
            'Total Pemasukan',
            'Laba/Rugi',
            'Deskripsi',
        ];
    }

    /**
     * @param mixed $project
     * @return array
     */
    public function map($project): array
    {
        static $no = 0;
        $no++;

        $totalIncomes = $project->incomes()->sum('amount') ?? 0;
        $totalExpenses = $project->expenses()->sum('amount') ?? 0;
        $profit = $totalIncomes - $totalExpenses;

        return [
            $no,
            $project->project_code,
            $project->project_name,
            $project->client_name,
            match ($project->status) {
                'draft' => 'Draf',
                'active' => 'Aktif',
                'on_hold' => 'Ditunda',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
                default => '-',
            },
            $project->start_date ? $project->start_date->format('d/m/Y') : '-',
            $project->end_date ? $project->end_date->format('d/m/Y') : '-',
            $project->duration_days ?? '-',
            $project->total_value ? 'Rp ' . number_format($project->total_value, 0, ',', '.') : '-',
            $project->paymentTerms()->count(),
            'Rp ' . number_format($totalExpenses, 0, ',', '.'),
            'Rp ' . number_format($totalIncomes, 0, ',', '.'),
            'Rp ' . number_format($profit, 0, ',', '.'),
            $project->description ?? '-',
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    /**
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 15,
            'C' => 30,
            'D' => 25,
            'E' => 12,
            'F' => 15,
            'G' => 15,
            'H' => 12,
            'I' => 20,
            'J' => 20,
            'K' => 20,
            'L' => 20,
            'M' => 20,
            'N' => 40,
        ];
    }
}
