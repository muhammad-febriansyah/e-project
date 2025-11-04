<?php

namespace App\Exports\Sheets;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SummarySheet implements FromCollection, WithTitle, WithHeadings, WithStyles, WithColumnWidths
{
    protected $project;

    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    public function collection()
    {
        $data = [];

        // HEADER
        $data[] = ['RINGKASAN LENGKAP PROYEK', '', '', ''];
        $data[] = ['', '', '', ''];

        // AKTIVITAS & RINGKASAN
        $totalExpenses = $this->project->expenses()->sum('amount');
        $totalIncomes = $this->project->incomes()->sum('amount');
        $totalProfit = $totalIncomes - $totalExpenses;

        $data[] = ['AKTIVITAS & RINGKASAN', '', '', ''];
        $data[] = ['Dibuat', $this->project->created_at->format('d M Y H:i'), '', ''];
        $data[] = ['Diperbarui', $this->project->updated_at->format('d M Y H:i'), '', ''];
        $data[] = ['Jumlah Termin Pembayaran', $this->project->paymentTerms()->count() . ' termin', '', ''];
        $data[] = ['Total Pengeluaran', 'Rp ' . number_format($totalExpenses, 0, ',', '.'), '', ''];
        $data[] = ['Jumlah Item Proyek', $this->project->projectDetails()->count() . ' item', '', ''];
        $data[] = ['Total Laba', 'Rp ' . number_format($totalProfit, 0, ',', '.'), '', ''];
        $data[] = ['', '', '', ''];

        // PROJECT DETAILS (RAB)
        $data[] = ['PROJECT DETAILS (RAB)', '', '', ''];
        $projectDetails = $this->project->projectDetails;
        $data[] = ['Item Pekerjaan', 'Qty', 'Satuan', 'Total'];
        foreach ($projectDetails as $detail) {
            $data[] = [
                $detail->item_name,
                number_format($detail->quantity, 2, ',', '.'),
                $detail->unit,
                'Rp ' . number_format($detail->total_price, 0, ',', '.')
            ];
        }
        $totalProjectDetails = $projectDetails->sum('total_price');
        $data[] = ['TOTAL PROJECT DETAILS', '', '', 'Rp ' . number_format($totalProjectDetails, 0, ',', '.')];
        $data[] = ['', '', '', ''];

        // PEMASUKAN
        $data[] = ['PEMASUKAN', '', '', ''];
        $incomes = $this->project->incomes;
        $data[] = ['Nama Item', 'Qty', 'Tanggal', 'Total'];
        foreach ($incomes as $income) {
            $data[] = [
                $income->item_name,
                number_format($income->quantity, 2, ',', '.') . ' ' . $income->unit,
                $income->income_date->format('d/m/Y'),
                'Rp ' . number_format($income->amount, 0, ',', '.')
            ];
        }
        $totalIncomes = $incomes->sum('amount');
        $data[] = ['TOTAL PEMASUKAN', '', '', 'Rp ' . number_format($totalIncomes, 0, ',', '.')];
        $data[] = ['', '', '', ''];

        // MATERIAL
        $data[] = ['PENGELUARAN - MATERIAL', '', '', ''];
        $materialExpenses = $this->project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Material'))->get();
        $data[] = ['Nama Item', 'Qty', 'Tanggal', 'Total'];
        foreach ($materialExpenses as $expense) {
            $data[] = [
                $expense->item_name ?? $expense->expense_name,
                number_format($expense->quantity ?? 0, 2, ',', '.') . ' ' . ($expense->unit ?? ''),
                $expense->expense_date->format('d/m/Y'),
                'Rp ' . number_format($expense->amount, 0, ',', '.')
            ];
        }
        $totalMaterial = $materialExpenses->sum('amount');
        $data[] = ['TOTAL MATERIAL', '', '', 'Rp ' . number_format($totalMaterial, 0, ',', '.')];
        $data[] = ['', '', '', ''];

        // ALAT KERJA
        $data[] = ['PENGELUARAN - ALAT KERJA', '', '', ''];
        $alatKerjaExpenses = $this->project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Alat Kerja'))->get();
        $data[] = ['Nama Item', 'Qty', 'Tanggal', 'Total'];
        foreach ($alatKerjaExpenses as $expense) {
            $data[] = [
                $expense->item_name ?? $expense->expense_name,
                number_format($expense->quantity ?? 0, 2, ',', '.') . ' ' . ($expense->unit ?? ''),
                $expense->expense_date->format('d/m/Y'),
                'Rp ' . number_format($expense->amount, 0, ',', '.')
            ];
        }
        $totalAlatKerja = $alatKerjaExpenses->sum('amount');
        $data[] = ['TOTAL ALAT KERJA', '', '', 'Rp ' . number_format($totalAlatKerja, 0, ',', '.')];
        $data[] = ['', '', '', ''];

        // UPAH PEKERJA
        $data[] = ['PENGELUARAN - UPAH PEKERJA', '', '', ''];
        $upahPekerjaExpenses = $this->project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Upah Pekerja'))->get();
        $data[] = ['Nama Item', 'Qty', 'Tanggal', 'Total'];
        foreach ($upahPekerjaExpenses as $expense) {
            $data[] = [
                $expense->item_name ?? $expense->expense_name,
                number_format($expense->quantity ?? 0, 2, ',', '.') . ' ' . ($expense->unit ?? ''),
                $expense->expense_date->format('d/m/Y'),
                'Rp ' . number_format($expense->amount, 0, ',', '.')
            ];
        }
        $totalUpahPekerja = $upahPekerjaExpenses->sum('amount');
        $data[] = ['TOTAL UPAH PEKERJA', '', '', 'Rp ' . number_format($totalUpahPekerja, 0, ',', '.')];
        $data[] = ['', '', '', ''];

        // OPERASIONAL
        $data[] = ['PENGELUARAN - OPERASIONAL', '', '', ''];
        $operasionalExpenses = $this->project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Operasional'))->get();
        $data[] = ['Nama Item', 'Qty', 'Tanggal', 'Total'];
        foreach ($operasionalExpenses as $expense) {
            $data[] = [
                $expense->item_name ?? $expense->expense_name,
                number_format($expense->quantity ?? 0, 2, ',', '.') . ' ' . ($expense->unit ?? ''),
                $expense->expense_date->format('d/m/Y'),
                'Rp ' . number_format($expense->amount, 0, ',', '.')
            ];
        }
        $totalOperasional = $operasionalExpenses->sum('amount');
        $data[] = ['TOTAL OPERASIONAL', '', '', 'Rp ' . number_format($totalOperasional, 0, ',', '.')];
        $data[] = ['', '', '', ''];

        // TAMBAHAN
        $data[] = ['PENGELUARAN - TAMBAHAN', '', '', ''];
        $tambahanExpenses = $this->project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Tambahan'))->get();
        $data[] = ['Nama Item', 'Qty', 'Tanggal', 'Total'];
        foreach ($tambahanExpenses as $expense) {
            $data[] = [
                $expense->item_name ?? $expense->expense_name,
                number_format($expense->quantity ?? 0, 2, ',', '.') . ' ' . ($expense->unit ?? ''),
                $expense->expense_date->format('d/m/Y'),
                'Rp ' . number_format($expense->amount, 0, ',', '.')
            ];
        }
        $totalTambahan = $tambahanExpenses->sum('amount');
        $data[] = ['TOTAL TAMBAHAN', '', '', 'Rp ' . number_format($totalTambahan, 0, ',', '.')];
        $data[] = ['', '', '', ''];

        // SUMMARY KEUANGAN
        $totalExpenses = $totalMaterial + $totalAlatKerja + $totalUpahPekerja + $totalOperasional + $totalTambahan;
        $grossProfit = $totalIncomes - $totalExpenses;
        $profitMargin = $totalIncomes > 0 ? ($grossProfit / $totalIncomes) * 100 : 0;

        $data[] = ['RINGKASAN KEUANGAN', '', '', ''];
        $data[] = ['Nilai Kontrak', '', '', 'Rp ' . number_format($this->project->total_value, 0, ',', '.')];
        $data[] = ['Total Project Details (RAB)', '', '', 'Rp ' . number_format($totalProjectDetails, 0, ',', '.')];
        $data[] = ['Total Pemasukan Diterima', '', '', 'Rp ' . number_format($totalIncomes, 0, ',', '.')];
        $data[] = ['Total Pengeluaran', '', '', 'Rp ' . number_format($totalExpenses, 0, ',', '.')];
        $data[] = ['  - Material', '', '', 'Rp ' . number_format($totalMaterial, 0, ',', '.')];
        $data[] = ['  - Alat Kerja', '', '', 'Rp ' . number_format($totalAlatKerja, 0, ',', '.')];
        $data[] = ['  - Upah Pekerja', '', '', 'Rp ' . number_format($totalUpahPekerja, 0, ',', '.')];
        $data[] = ['  - Operasional', '', '', 'Rp ' . number_format($totalOperasional, 0, ',', '.')];
        $data[] = ['  - Tambahan', '', '', 'Rp ' . number_format($totalTambahan, 0, ',', '.')];
        $data[] = ['Laba Kotor', '', '', 'Rp ' . number_format($grossProfit, 0, ',', '.')];
        $data[] = ['Margin Keuntungan', '', '', number_format($profitMargin, 2, ',', '.') . '%'];

        return collect($data);
    }

    public function headings(): array
    {
        return ['Keterangan', 'Nilai 1', 'Nilai 2', 'Total'];
    }

    public function title(): string
    {
        return 'Ringkasan';
    }

    public function styles(Worksheet $sheet)
    {
        $styles = [
            1 => ['font' => ['bold' => true, 'size' => 14], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '3B82F6']], 'font' => ['color' => ['rgb' => 'FFFFFF']]],
        ];

        // Apply bold to section headers dynamically
        $rowNumber = 1;
        foreach ($this->collection() as $row) {
            $rowNumber++;
            if (isset($row[0]) && (
                str_contains($row[0], 'AKTIVITAS') ||
                str_contains($row[0], 'PROJECT DETAILS') ||
                str_contains($row[0], 'PEMASUKAN') ||
                str_contains($row[0], 'PENGELUARAN') ||
                str_contains($row[0], 'RINGKASAN KEUANGAN') ||
                str_contains($row[0], 'TOTAL')
            )) {
                $styles[$rowNumber] = ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'E2E8F0']]];
            }
        }

        return $styles;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 40,
            'B' => 15,
            'C' => 15,
            'D' => 20,
        ];
    }
}
