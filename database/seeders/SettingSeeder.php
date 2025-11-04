<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Manajemen Proyek',
            'site_description' => 'Sistem Manajemen Proyek Konstruksi',
            'company_name' => 'PT. Bangun Maju Sejahtera',
            'company_address' => 'Jl. Sudirman No. 123, Jakarta Pusat',
            'company_phone' => '021-12345678',
            'company_email' => 'info@bangunmaju.co.id',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        $this->command->info('Settings seeded successfully!');
    }
}
