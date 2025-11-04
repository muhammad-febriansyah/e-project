<?php

namespace App\Support;

use App\Models\Project;

class IncomeTotals
{
    /**
     * Calculate income totals for a project, aggregating legacy income records
     * together with progress & disbursement records stored on the project.
     */
    public static function forProject(Project|int|string|null $project): array
    {
        $projectModel = self::resolveProject($project);

        if (! $projectModel) {
            return [
                'progress' => 0.0,
                'pencairan' => 0.0,
                'total' => 0.0,
            ];
        }

        $progressFromProgresses = (float) ($projectModel->incomeProgresses()->sum('amount') ?? 0);
        $pencairanFromDisbursements = (float) ($projectModel->incomeDisbursements()->sum('amount') ?? 0);

        $useNewTables = ($progressFromProgresses > 0) || ($pencairanFromDisbursements > 0);

        if ($useNewTables) {
            $progress = $progressFromProgresses;
            $pencairan = $pencairanFromDisbursements;
            $total = $progress + $pencairan;
        } else {
            $progressFromIncomes = (float) ($projectModel->incomes()
                ->where('type', 'progress')
                ->sum('amount') ?? 0);

            $pencairanFromIncomes = (float) ($projectModel->incomes()
                ->where('type', 'pencairan')
                ->sum('amount') ?? 0);

            $totalFromIncomes = (float) ($projectModel->incomes()->sum('amount') ?? 0);

            $progress = $progressFromIncomes;
            $pencairan = $pencairanFromIncomes;
            $total = $totalFromIncomes;
        }

        return [
            'progress' => $progress,
            'pencairan' => $pencairan,
            'total' => $total,
        ];
    }

    protected static function resolveProject(Project|int|string|null $project): ?Project
    {
        if ($project instanceof Project) {
            return $project;
        }

        if (blank($project)) {
            return null;
        }

        return Project::find($project);
    }
}
