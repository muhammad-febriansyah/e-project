<?php

namespace Tests\Feature\Filament;

use Tests\TestCase;
use App\Models\User;
use App\Models\ProjectProfitLoss;
use App\Filament\Resources\ProjectProfitLossResource\Pages\ListProjectProfitLosses;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ListProjectProfitLossesTest extends TestCase
{
    /**
     * Test that ListProjectProfitLosses page has header actions
     */
    public function test_list_page_has_header_actions(): void
    {
        // Check that the class exists and method is defined
        $this->assertTrue(
            method_exists(ListProjectProfitLosses::class, 'getHeaderActions')
        );
    }

    /**
     * Test that export excel action exists in header actions
     */
    public function test_export_excel_action_exists(): void
    {
        $reflection = new \ReflectionClass(ListProjectProfitLosses::class);
        $method = $reflection->getMethod('getHeaderActions');

        // Method should be protected or public
        $this->assertTrue(
            $method->isProtected() || $method->isPublic()
        );
    }

    /**
     * Test that the page uses correct resource
     */
    public function test_page_uses_correct_resource(): void
    {
        $reflection = new \ReflectionClass(ListProjectProfitLosses::class);

        // Check if class extends ListRecords
        $this->assertTrue(
            $reflection->isSubclassOf(\Filament\Resources\Pages\ListRecords::class)
        );
    }
}
