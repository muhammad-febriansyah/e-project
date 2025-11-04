<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\PaymentTerm;
use App\Models\Project;
use App\Models\ProjectDetail;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'project_code' => 'PRJ-001',
                'project_name' => 'Pembangunan Ruko 3 Lantai - Jl. Sudirman',
                'client_name' => 'PT. Maju Sejahtera',
                'description' => 'Proyek pembangunan ruko 3 lantai dengan luas bangunan 400m2',
                'start_date' => '2025-01-15',
                'end_date' => '2025-07-15',
                'duration_days' => 180,
                'total_value' => 2500000000,
                'status' => 'active',
            ],
            [
                'project_code' => 'PRJ-002',
                'project_name' => 'Renovasi Kantor PT. Berkah Mandiri',
                'client_name' => 'PT. Berkah Mandiri',
                'description' => 'Renovasi total kantor 2 lantai termasuk interior dan eksterior',
                'start_date' => '2024-11-01',
                'end_date' => '2025-02-01',
                'duration_days' => 90,
                'total_value' => 850000000,
                'status' => 'active',
            ],
            [
                'project_code' => 'PRJ-003',
                'project_name' => 'Pembangunan Rumah Tinggal 2 Lantai - BSD',
                'client_name' => 'Bapak Rudi Hartono',
                'description' => 'Rumah tinggal mewah dengan kolam renang dan taman',
                'start_date' => '2024-09-01',
                'end_date' => '2025-03-01',
                'duration_days' => 180,
                'total_value' => 1800000000,
                'status' => 'completed',
            ],
            [
                'project_code' => 'PRJ-004',
                'project_name' => 'Pembangunan Gudang Distribusi - Cibitung',
                'client_name' => 'CV. Logistik Nusantara',
                'description' => 'Gudang distribusi 1000m2 dengan loading dock',
                'start_date' => '2025-02-01',
                'end_date' => '2025-06-01',
                'duration_days' => 120,
                'total_value' => 3200000000,
                'status' => 'active',
            ],
            [
                'project_code' => 'PRJ-005',
                'project_name' => 'Renovasi Gedung Sekolah SD Harapan',
                'client_name' => 'Yayasan Pendidikan Harapan',
                'description' => 'Renovasi 10 ruang kelas dan fasilitas umum',
                'start_date' => '2024-12-01',
                'end_date' => '2025-03-01',
                'duration_days' => 90,
                'total_value' => 650000000,
                'status' => 'active',
            ],
            [
                'project_code' => 'PRJ-006',
                'project_name' => 'Pembangunan Kost 3 Lantai - Depok',
                'client_name' => 'Ibu Siti Nurhaliza',
                'description' => 'Kost modern 24 kamar dengan fasilitas lengkap',
                'start_date' => '2024-08-01',
                'end_date' => '2025-01-01',
                'duration_days' => 150,
                'total_value' => 1950000000,
                'status' => 'completed',
            ],
            [
                'project_code' => 'PRJ-007',
                'project_name' => 'Pembangunan Pabrik Garmen - Tangerang',
                'client_name' => 'PT. Textile Indonesia',
                'description' => 'Pabrik garmen 2000m2 dengan sistem ventilasi modern',
                'start_date' => '2025-03-01',
                'end_date' => '2025-09-01',
                'duration_days' => 180,
                'total_value' => 4500000000,
                'status' => 'draft',
            ],
            [
                'project_code' => 'PRJ-008',
                'project_name' => 'Renovasi Cafe & Restaurant - Senopati',
                'client_name' => 'Bapak Tommy Wijaya',
                'description' => 'Renovasi total cafe dengan konsep modern minimalis',
                'start_date' => '2024-10-15',
                'end_date' => '2025-01-15',
                'duration_days' => 90,
                'total_value' => 580000000,
                'status' => 'completed',
            ],
            [
                'project_code' => 'PRJ-009',
                'project_name' => 'Pembangunan Mini Market - Bekasi',
                'client_name' => 'CV. Retail Modern',
                'description' => 'Mini market 2 lantai dengan area parkir',
                'start_date' => '2025-01-01',
                'end_date' => '2025-05-01',
                'duration_days' => 120,
                'total_value' => 1200000000,
                'status' => 'active',
            ],
            [
                'project_code' => 'PRJ-010',
                'project_name' => 'Pembangunan Apartemen 5 Lantai - Kemang',
                'client_name' => 'PT. Property Investama',
                'description' => 'Apartemen boutique 20 unit dengan fasilitas premium',
                'start_date' => '2025-02-15',
                'end_date' => '2026-02-15',
                'duration_days' => 365,
                'total_value' => 12000000000,
                'status' => 'active',
            ],
        ];

        foreach ($projects as $projectData) {
            $project = Project::create($projectData);

            // Create payment terms
            $this->createPaymentTerms($project);

            // Create expenses
            $this->createExpenses($project);

            // Create project details
            $this->createProjectDetails($project);

            // Calculate profit/loss
            $project->calculateProfitLoss();
        }
    }

    private function createPaymentTerms(Project $project)
    {
        $terms = [
            [
                'term_number' => 1,
                'term_name' => 'Down Payment (DP)',
                'percentage' => 30,
                'amount' => $project->total_value * 0.30,
                'due_date' => $project->start_date,
                'payment_date' => $project->start_date,
                'status' => 'paid',
                'notes' => 'Pembayaran awal proyek',
            ],
            [
                'term_number' => 2,
                'term_name' => 'Progress 50%',
                'percentage' => 40,
                'amount' => $project->total_value * 0.40,
                'due_date' => $project->start_date->copy()->addDays($project->duration_days / 2),
                'payment_date' => in_array($project->status, ['completed']) ? $project->start_date->copy()->addDays($project->duration_days / 2) : null,
                'status' => in_array($project->status, ['completed']) ? 'paid' : 'pending',
                'notes' => 'Pembayaran progres pekerjaan 50%',
            ],
            [
                'term_number' => 3,
                'term_name' => 'Pelunasan',
                'percentage' => 30,
                'amount' => $project->total_value * 0.30,
                'due_date' => $project->end_date,
                'payment_date' => $project->status === 'completed' ? $project->end_date : null,
                'status' => $project->status === 'completed' ? 'paid' : 'pending',
                'notes' => 'Pembayaran terakhir setelah proyek selesai',
            ],
        ];

        foreach ($terms as $term) {
            $project->paymentTerms()->create($term);
        }
    }

    private function createExpenses(Project $project)
    {
        $categories = ExpenseCategory::all();
        $totalExpense = $project->total_value * 0.65; // 65% dari nilai kontrak

        $expenses = [
            [
                'category_id' => $categories->where('category_name', 'Material Bangunan')->first()->id,
                'expense_name' => 'Semen, Pasir, Batu',
                'description' => 'Pembelian material dasar bangunan',
                'amount' => $totalExpense * 0.35,
                'expense_date' => $project->start_date->copy()->addDays(5),
                'vendor_name' => 'UD. Bahan Bangunan Jaya',
                'receipt_number' => 'INV-' . $project->project_code . '-001',
                'payment_method' => 'transfer',
                'status' => 'approved',
            ],
            [
                'category_id' => $categories->where('category_name', 'Tenaga Kerja')->first()->id,
                'expense_name' => 'Upah Tukang & Mandor',
                'description' => 'Pembayaran upah tenaga kerja',
                'amount' => $totalExpense * 0.30,
                'expense_date' => $project->start_date->copy()->addDays(10),
                'vendor_name' => null,
                'receipt_number' => 'PAY-' . $project->project_code . '-001',
                'payment_method' => 'cash',
                'status' => 'approved',
            ],
            [
                'category_id' => $categories->where('category_name', 'Peralatan & Sewa')->first()->id,
                'expense_name' => 'Sewa Alat Berat & Scaffolding',
                'description' => 'Sewa excavator, concrete pump, scaffolding',
                'amount' => $totalExpense * 0.15,
                'expense_date' => $project->start_date->copy()->addDays(3),
                'vendor_name' => 'PT. Rental Alat Konstruksi',
                'receipt_number' => 'INV-RENTAL-' . rand(1000, 9999),
                'payment_method' => 'transfer',
                'status' => 'approved',
            ],
            [
                'category_id' => $categories->where('category_name', 'Transportasi')->first()->id,
                'expense_name' => 'Biaya Pengiriman Material',
                'description' => 'Ongkos kirim material ke lokasi proyek',
                'amount' => $totalExpense * 0.08,
                'expense_date' => $project->start_date->copy()->addDays(7),
                'vendor_name' => 'CV. Angkutan Cepat',
                'receipt_number' => 'TRN-' . rand(1000, 9999),
                'payment_method' => 'cash',
                'status' => 'approved',
            ],
            [
                'category_id' => $categories->where('category_name', 'Konsumsi')->first()->id,
                'expense_name' => 'Konsumsi Pekerja',
                'description' => 'Makan siang untuk pekerja',
                'amount' => $totalExpense * 0.05,
                'expense_date' => $project->start_date->copy()->addDays(15),
                'vendor_name' => 'Warung Ibu Siti',
                'receipt_number' => null,
                'payment_method' => 'cash',
                'status' => 'approved',
            ],
            [
                'category_id' => $categories->where('category_name', 'Administrasi')->first()->id,
                'expense_name' => 'Perizinan & Dokumentasi',
                'description' => 'IMB dan dokumen perizinan',
                'amount' => $totalExpense * 0.07,
                'expense_date' => $project->start_date->copy()->subDays(10),
                'vendor_name' => null,
                'receipt_number' => 'ADM-' . rand(1000, 9999),
                'payment_method' => 'transfer',
                'status' => 'approved',
            ],
        ];

        foreach ($expenses as $expense) {
            $project->expenses()->create($expense);
        }
    }

    private function createProjectDetails(Project $project)
    {
        $details = [
            [
                'item_name' => 'Pekerjaan Pondasi',
                'description' => 'Pondasi footplate dan sloof beton bertulang',
                'quantity' => 100,
                'unit' => 'm3',
                'unit_price' => ($project->total_value * 0.15) / 100,
                'total_price' => $project->total_value * 0.15,
                'notes' => 'Termasuk galian tanah dan urugan',
            ],
            [
                'item_name' => 'Struktur Beton',
                'description' => 'Kolom, balok, dan plat lantai',
                'quantity' => 200,
                'unit' => 'm3',
                'unit_price' => ($project->total_value * 0.30) / 200,
                'total_price' => $project->total_value * 0.30,
                'notes' => 'Mutu beton K-300',
            ],
            [
                'item_name' => 'Pekerjaan Dinding',
                'description' => 'Pasangan bata merah dan plester',
                'quantity' => 500,
                'unit' => 'm2',
                'unit_price' => ($project->total_value * 0.20) / 500,
                'total_price' => $project->total_value * 0.20,
                'notes' => 'Termasuk acian dan pengecatan',
            ],
            [
                'item_name' => 'Pekerjaan Atap',
                'description' => 'Rangka baja ringan dan genteng metal',
                'quantity' => 1,
                'unit' => 'ls',
                'unit_price' => $project->total_value * 0.10,
                'total_price' => $project->total_value * 0.10,
                'notes' => 'Termasuk plafon gypsum',
            ],
            [
                'item_name' => 'Pekerjaan Lantai & Keramik',
                'description' => 'Pemasangan keramik lantai dan dinding',
                'quantity' => 400,
                'unit' => 'm2',
                'unit_price' => ($project->total_value * 0.10) / 400,
                'total_price' => $project->total_value * 0.10,
                'notes' => 'Keramik ukuran 60x60',
            ],
            [
                'item_name' => 'Pekerjaan Finishing',
                'description' => 'Cat, pintu, jendela, sanitair, listrik',
                'quantity' => 1,
                'unit' => 'ls',
                'unit_price' => $project->total_value * 0.15,
                'total_price' => $project->total_value * 0.15,
                'notes' => 'Termasuk instalasi listrik dan air',
            ],
        ];

        foreach ($details as $detail) {
            $project->projectDetails()->create($detail);
        }
    }
}
