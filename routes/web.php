<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project;

Route::get('/', function () {
    return redirect()->route('filament.admin.auth.login');
})->name('home');

Route::get('/project/{project}/pdf-preview', function (Project $project) {
    $project->load(['projectDetails', 'incomes', 'expenses.category', 'paymentTerms']);

    // Sanitize data
    $sanitize = function(?string $string): string {
        if ($string === null) return '';
        $string = str_replace("\0", '', $string);
        $string = mb_convert_encoding($string, 'UTF-8', 'UTF-8');
        $string = iconv('UTF-8', 'UTF-8//IGNORE', $string);
        return $string ?: '';
    };

    // Clean all text fields
    $textFields = ['project_name', 'project_code', 'client_name', 'description'];
    foreach ($textFields as $field) {
        if (isset($project->$field)) {
            $project->$field = $sanitize($project->$field);
        }
    }

    foreach ($project->projectDetails as $detail) {
        foreach (['item_name', 'description', 'unit'] as $field) {
            if (isset($detail->$field)) {
                $detail->$field = $sanitize($detail->$field);
            }
        }
    }

    foreach ($project->incomes as $income) {
        foreach (['item_name', 'description', 'unit', 'payment_method', 'notes'] as $field) {
            if (isset($income->$field)) {
                $income->$field = $sanitize($income->$field);
            }
        }
    }

    foreach ($project->expenses as $expense) {
        foreach (['expense_name', 'item_name', 'description', 'unit', 'vendor_name', 'payment_method', 'notes'] as $field) {
            if (isset($expense->$field)) {
                $expense->$field = $sanitize($expense->$field);
            }
        }
        if ($expense->category && isset($expense->category->category_name)) {
            $expense->category->category_name = $sanitize($expense->category->category_name);
        }
    }

    return view('pdf.project-report', ['project' => $project]);
})->name('project.pdf.preview')->middleware('auth');
