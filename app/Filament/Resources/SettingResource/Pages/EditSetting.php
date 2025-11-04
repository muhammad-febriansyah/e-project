<?php

namespace App\Filament\Resources\SettingResource\Pages;

use App\Filament\Resources\SettingResource;
use App\Models\Setting;
use Filament\Resources\Pages\EditRecord;

class EditSetting extends EditRecord
{
    protected static string $resource = SettingResource::class;

    public function mount(int | string $record): void
    {
        if (! is_numeric($record)) {
            $record = Setting::query()->firstOrCreate([])->getKey();
        }

        if (! Setting::query()->whereKey($record)->exists()) {
            $record = Setting::query()->firstOrCreate([])->getKey();
        }

        parent::mount($record);
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getBreadcrumb(): string
    {
        return 'Pengaturan';
    }

    public function getTitle(): string
    {
        return 'Pengaturan Situs';
    }
}
