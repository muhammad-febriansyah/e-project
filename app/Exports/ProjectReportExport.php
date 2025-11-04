<?php

namespace App\Exports;

use App\Models\Project;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ProjectReportExport implements WithMultipleSheets
{
    protected $project;

    public function __construct(Project $project)
    {
        $this->project = $project;
    }

    public function sheets(): array
    {
        return [
            new Sheets\ProjectInfoSheet($this->project),
            new Sheets\ProjectDetailsSheet($this->project),
            new Sheets\IncomesSheet($this->project),
            new Sheets\MaterialExpensesSheet($this->project),
            new Sheets\AlatKerjaExpensesSheet($this->project),
            new Sheets\UpahPekerjaExpensesSheet($this->project),
            new Sheets\OperasionalExpensesSheet($this->project),
            new Sheets\TambahanExpensesSheet($this->project),
            new Sheets\SummarySheet($this->project),
        ];
    }
}
