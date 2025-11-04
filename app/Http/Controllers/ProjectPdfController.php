<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProjectPdfController extends Controller
{
    /**
     * Export all projects to PDF
     */
    public function exportAll()
    {
        $projects = Project::with(['paymentTerms', 'expenses', 'incomes'])->get();

        $pdf = Pdf::loadView('pdf.projects', [
            'projects' => $projects,
            'title' => 'Laporan Semua Proyek',
            'date' => now()->format('d F Y'),
        ]);

        return $pdf->download('laporan-proyek-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export selected projects to PDF
     */
    public function exportSelected(Request $request)
    {
        $projectIds = $request->input('ids', []);
        $projects = Project::with(['paymentTerms', 'expenses', 'incomes'])
            ->whereIn('id', $projectIds)
            ->get();

        $pdf = Pdf::loadView('pdf.projects', [
            'projects' => $projects,
            'title' => 'Laporan Proyek Terpilih',
            'date' => now()->format('d F Y'),
        ]);

        return $pdf->download('laporan-proyek-terpilih-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export single project to PDF
     */
    public function exportSingle($id)
    {
        $project = Project::with(['paymentTerms', 'expenses', 'incomes', 'projectDetails', 'incomeProgresses', 'incomeDisbursements'])
            ->findOrFail($id);

        $totalIncomes = ($project->incomes()->sum('amount') ?? 0)
            + ($project->incomeProgresses()->sum('amount') ?? 0)
            + ($project->incomeDisbursements()->sum('amount') ?? 0);
        $totalExpenses = $project->expenses()->sum('amount') ?? 0;
        $profit = $totalIncomes - $totalExpenses;

        $pdf = Pdf::loadView('pdf.project-single', [
            'project' => $project,
            'totalIncomes' => $totalIncomes,
            'totalExpenses' => $totalExpenses,
            'profit' => $profit,
            'date' => now()->format('d F Y'),
        ]);

        return $pdf->download('proyek-' . $project->project_code . '.pdf');
    }
}
