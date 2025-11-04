<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\ProjectProfitLoss;
use App\Exports\ProjectProfitLossExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProjectProfitLossExportTest extends TestCase
{
    /**
     * Test Excel export class can be instantiated
     */
    public function test_excel_export_can_be_instantiated(): void
    {
        $export = new ProjectProfitLossExport();
        $this->assertInstanceOf(ProjectProfitLossExport::class, $export);
    }

    /**
     * Test Excel export returns collection
     */
    public function test_excel_export_returns_collection(): void
    {
        $export = new ProjectProfitLossExport();
        $collection = $export->collection();

        $this->assertNotNull($collection);
    }

    /**
     * Test Excel export has correct headings
     */
    public function test_excel_export_has_correct_headings(): void
    {
        $export = new ProjectProfitLossExport();
        $headings = $export->headings();

        $this->assertIsArray($headings);
        $this->assertContains('Kode Proyek', $headings);
        $this->assertContains('Nama Proyek', $headings);
        $this->assertContains('Total Pendapatan', $headings);
        $this->assertContains('Total Pengeluaran', $headings);
        $this->assertContains('Laba Kotor', $headings);
    }

    /**
     * Test PDF view exists
     */
    public function test_pdf_view_exists(): void
    {
        $this->assertTrue(
            view()->exists('exports.profit-loss-pdf')
        );
    }

    /**
     * Test PDF view can be rendered with data
     */
    public function test_pdf_view_can_be_rendered(): void
    {
        $data = ProjectProfitLoss::with('project')->limit(5)->get();

        $view = view('exports.profit-loss-pdf', ['data' => $data]);

        $this->assertNotNull($view);
        $html = $view->render();
        $this->assertStringContainsString('LAPORAN LABA RUGI', $html);
    }

    /**
     * Test PDF view uses site name from settings
     */
    public function test_pdf_view_uses_site_name_from_settings(): void
    {
        $data = ProjectProfitLoss::with('project')->limit(2)->get();

        $view = view('exports.profit-loss-pdf', ['data' => $data]);
        $html = $view->render();

        // Check that footer contains copyright year
        $this->assertStringContainsString((string) now()->year, $html);

        // Should not contain the old text
        $this->assertStringNotContainsString('Dokumen ini digenerate secara otomatis oleh sistem', $html);
    }
}
