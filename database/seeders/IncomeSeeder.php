<?php

namespace Database\Seeders;

use App\Models\Income;
use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IncomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = Project::all();

        if ($projects->isEmpty()) {
            $this->command->warn('Tidak ada proyek. Buat proyek terlebih dahulu!');
            return;
        }

        $incomeSources = [
            'Bank Mandiri',
            'Bank BCA',
            'Bank BNI',
            'Bank BRI',
            'Pinjaman Teman',
            'Pinjaman Keluarga',
            'Modal Sendiri',
            'Investor',
            'Koperasi',
        ];

        $paymentMethods = ['cash', 'transfer', 'check', 'credit'];
        $statuses = ['pending', 'received'];

        foreach ($projects as $project) {
            // Buat 3-5 pemasukan per proyek
            $incomeCount = rand(3, 5);

            for ($i = 1; $i <= $incomeCount; $i++) {
                $quantity = rand(1, 100);
                $unitPrice = rand(500000, 5000000);
                $amount = $quantity * $unitPrice;

                Income::create([
                    'project_id' => $project->id,
                    'item_name' => 'Termin ' . $i . ' - ' . $project->project_name,
                    'description' => 'Pembayaran termin ke-' . $i . ' untuk proyek ' . $project->project_name,
                    'quantity' => $quantity,
                    'unit' => 'unit',
                    'unit_price' => $unitPrice,
                    'amount' => $amount,
                    'income_date' => now()->subDays(rand(1, 30)),
                    'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                    'income_source' => $incomeSources[array_rand($incomeSources)],
                    'status' => $statuses[array_rand($statuses)],
                    'notes' => 'Catatan pemasukan ' . $i,
                ]);
            }
        }

        $this->command->info('Data pemasukan dummy berhasil dibuat!');
    }
}
