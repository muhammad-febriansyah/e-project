<?php

namespace App\Filament\Resources\Incomes\Pages;

use App\Filament\Resources\Incomes\IncomeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProgressIncome extends CreateRecord
{
    protected static string $resource = IncomeResource::class;

    protected static ?string $title = 'Tambah Pemasukan Investor';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Force this page to create a progress income
        $data['type'] = 'progress';

        return $data;
    }
}

