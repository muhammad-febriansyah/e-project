<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Material',
                'description' => 'Pembelian material bangunan seperti semen, pasir, batu, besi, dll',
            ],
            [
                'category_name' => 'Alat Kerja',
                'description' => 'Pembelian dan sewa alat kerja, alat berat, scaffolding, concrete pump, dll',
            ],
            [
                'category_name' => 'Upah Pekerja',
                'description' => 'Upah tukang, mandor, dan pekerja lapangan',
            ],
            [
                'category_name' => 'Operasional',
                'description' => 'Biaya operasional seperti transportasi, listrik, air, konsumsi, dll',
            ],
            [
                'category_name' => 'Tambahan',
                'description' => 'Biaya tambahan lainnya seperti administrasi, perizinan, dokumentasi, dll',
            ],
        ];

        foreach ($categories as $category) {
            ExpenseCategory::create($category);
        }
    }
}
