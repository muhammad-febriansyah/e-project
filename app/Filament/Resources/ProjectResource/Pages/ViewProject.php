<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\ProjectResource;
use App\Exports\ProjectReportExport;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ViewProject extends ViewRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\Action::make('download_excel')
                ->label('Download Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(function () {
                    $filename = 'Laporan_Proyek_' . $this->record->project_code . '_' . date('Y-m-d') . '.xlsx';
                    return Excel::download(new ProjectReportExport($this->record), $filename);
                }),
            Actions\Action::make('download_pdf')
                ->label('Download PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    try {
                        // Load relations to avoid N+1 queries
                        $project = $this->record->load([
                            'projectDetails',
                            'incomes',
                            'expenses.category',
                            'paymentTerms'
                        ]);

                        // Sanitize all text fields to ensure UTF-8 encoding
                        $this->sanitizeProjectData($project);

                        $pdf = Pdf::loadView('pdf.project-report', [
                            'project' => $project,
                            'isAdmin' => auth()->user()->isAdmin(),
                        ]);
                        $pdf->setPaper('a4', 'portrait');
                        $pdf->setOptions([
                            'defaultFont' => 'DejaVu Sans',
                        ]);

                        $filename = 'Laporan_Proyek_' . $this->cleanFilename($this->record->project_code) . '_' . date('Y-m-d') . '.pdf';
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, $filename, ['Content-Type' => 'application/pdf']);
                    } catch (\Exception $e) {
                        $errorMessage = $this->cleanString($e->getMessage());

                        \Filament\Notifications\Notification::make()
                            ->title('Error Generate PDF')
                            ->body('Terjadi kesalahan saat membuat PDF')
                            ->danger()
                            ->send();

                        \Log::error('PDF Generation Error', [
                            'message' => $errorMessage,
                            'file' => $e->getFile(),
                            'line' => $e->getLine(),
                        ]);

                        return null;
                    }
                }),
            Actions\Action::make('recalculate_profit_loss')
                ->label('Hitung Ulang Laba/Rugi')
                ->icon('heroicon-o-calculator')
                ->color('warning')
                ->action(function () {
                    $this->record->calculateProfitLoss();
                    $this->redirect(static::getUrl(['record' => $this->record]));
                })
                ->successNotificationTitle('Perhitungan laba/rugi berhasil diperbarui')
                ->visible(fn () => auth()->user()->isAdmin()),
        ];
    }

    protected function getFooterWidgets(): array
    {
        return [
            ProjectResource\Widgets\ProjectFinancialSummary::class,
        ];
    }

    /**
     * Sanitize project data to ensure UTF-8 encoding
     */
    protected function sanitizeProjectData($project): void
    {
        // Sanitize main project fields
        $textFields = ['project_name', 'project_code', 'client_name', 'description'];
        foreach ($textFields as $field) {
            if (isset($project->$field) && is_string($project->$field)) {
                $project->$field = $this->cleanString($project->$field);
            }
        }

        // Sanitize project details
        if ($project->projectDetails) {
            foreach ($project->projectDetails as $detail) {
                $detailFields = ['item_name', 'description', 'unit'];
                foreach ($detailFields as $field) {
                    if (isset($detail->$field) && is_string($detail->$field)) {
                        $detail->$field = $this->cleanString($detail->$field);
                    }
                }
            }
        }

        // Sanitize incomes
        if ($project->incomes) {
            foreach ($project->incomes as $income) {
                $incomeFields = ['item_name', 'description', 'unit', 'payment_method', 'notes'];
                foreach ($incomeFields as $field) {
                    if (isset($income->$field) && is_string($income->$field)) {
                        $income->$field = $this->cleanString($income->$field);
                    }
                }
            }
        }

        // Sanitize expenses
        if ($project->expenses) {
            foreach ($project->expenses as $expense) {
                $expenseFields = ['expense_name', 'item_name', 'description', 'unit', 'vendor_name', 'payment_method', 'notes'];
                foreach ($expenseFields as $field) {
                    if (isset($expense->$field) && is_string($expense->$field)) {
                        $expense->$field = $this->cleanString($expense->$field);
                    }
                }

                // Sanitize category name if exists
                if ($expense->category && isset($expense->category->category_name)) {
                    $expense->category->category_name = $this->cleanString($expense->category->category_name);
                }
            }
        }
    }

    /**
     * Aggressively clean string to ensure valid UTF-8
     */
    protected function cleanString(?string $string): string
    {
        if ($string === null || $string === '') {
            return '';
        }

        // Remove null bytes
        $string = str_replace("\0", '', $string);

        // Use iconv to clean the string
        $cleaned = @iconv('UTF-8', 'UTF-8//IGNORE', $string);

        if ($cleaned === false || $cleaned === '') {
            // If iconv fails, return sanitized ASCII-only version
            return filter_var($string, FILTER_UNSAFE_RAW, FILTER_FLAG_STRIP_LOW | FILTER_FLAG_STRIP_HIGH) ?: '';
        }

        return $cleaned;
    }

    /**
     * Clean filename to ensure it's ASCII-safe
     */
    protected function cleanFilename(?string $string): string
    {
        if ($string === null || $string === '') {
            return 'project';
        }

        // Replace common Indonesian characters
        $string = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '_', $string);

        // Keep only ASCII characters, numbers, dash, underscore
        $string = preg_replace('/[^a-zA-Z0-9_-]/', '_', $string);

        return $string ?: 'project';
    }
}
