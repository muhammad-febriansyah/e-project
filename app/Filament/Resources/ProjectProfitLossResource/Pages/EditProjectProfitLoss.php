<?php

namespace App\Filament\Resources\ProjectProfitLossResource\Pages;

use App\Filament\Resources\ProjectProfitLossResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProjectProfitLoss extends EditRecord
{
    protected static string $resource = ProjectProfitLossResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
