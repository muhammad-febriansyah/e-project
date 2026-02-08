<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Proyek {{ e($project->project_code) }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #3B82F6;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #3B82F6;
            font-size: 18pt;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .section-title {
            background-color: #3B82F6;
            color: white;
            padding: 8px 10px;
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .subsection-title {
            background-color: #E2E8F0;
            padding: 6px 10px;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 8px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        table th {
            background-color: #E2E8F0;
            padding: 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #CBD5E1;
        }
        table td {
            padding: 6px 8px;
            border: 1px solid #E2E8F0;
        }
        .info-table td:first-child {
            font-weight: bold;
            width: 35%;
            background-color: #F8FAFC;
        }
        .total-row {
            background-color: #FEF3C7;
            font-weight: bold;
        }
        .summary-box {
            background-color: #F0F9FF;
            border: 2px solid #3B82F6;
            padding: 15px;
            margin-top: 10px;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #DBEAFE;
        }
        .summary-item:last-child {
            border-bottom: none;
        }
        .summary-item.highlight {
            font-weight: bold;
            font-size: 11pt;
            color: #1E40AF;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <h1>LAPORAN PROYEK</h1>
        <p><strong>{{ e($project->project_name ?? 'N/A') }}</strong></p>
        <p>Kode: {{ e($project->project_code ?? 'N/A') }} | Klien: {{ e($project->client_name ?? 'N/A') }}</p>
        <p>Periode: {{ $project->start_date ? $project->start_date->format('d/m/Y') : 'N/A' }} - {{ $project->end_date ? $project->end_date->format('d/m/Y') : 'N/A' }}</p>
    </div>

    <!-- INFO PROYEK -->
    <div class="section">
        <div class="section-title">INFORMASI PROYEK</div>
        <table class="info-table">
            <tr>
                <td>Status Proyek</td>
                <td>{{ match($project->status) {
                    'draft' => 'Draf',
                    'active' => 'Aktif',
                    'on_hold' => 'Ditunda',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    default => '-'
                } }}</td>
            </tr>
            <tr>
                <td>Durasi Proyek</td>
                <td>{{ $project->duration_days }} hari</td>
            </tr>
            @if($isAdmin ?? true)
            <tr>
                <td>Nilai Kontrak</td>
                <td>Rp {{ number_format($project->total_value, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr>
                <td>Dibuat</td>
                <td>{{ $project->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Terakhir Diperbarui</td>
                <td>{{ $project->updated_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
    </div>

    <!-- AKTIVITAS & RINGKASAN -->
    @php
        $totalExpenses = $project->expenses->sum('amount');
        $totalIncomes = $project->incomes->sum('amount');
        $totalProfit = $totalIncomes - $totalExpenses;
    @endphp
    <div class="section">
        <div class="section-title">AKTIVITAS & RINGKASAN</div>
        <table class="info-table">
            <tr>
                <td>Dibuat</td>
                <td>{{ $project->created_at->format('d M Y H:i') }}</td>
            </tr>
            <tr>
                <td>Diperbarui</td>
                <td>{{ $project->updated_at->format('d M Y H:i') }}</td>
            </tr>
            <tr>
                <td>Jumlah Termin Pembayaran</td>
                <td>{{ $project->paymentTerms->count() }} termin</td>
            </tr>
            <tr>
                <td>Total Pengeluaran</td>
                <td>Rp {{ number_format($totalExpenses, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Jumlah Item Proyek</td>
                <td>{{ $project->projectDetails->count() }} item</td>
            </tr>
            @if($isAdmin ?? true)
            <tr>
                <td>Total Laba</td>
                <td>Rp {{ number_format($totalProfit, 0, ',', '.') }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- PROJECT DETAILS (RAB) -->
    @if($project->projectDetails->count() > 0)
    <div class="section">
        <div class="section-title">PROJECT DETAILS (RAB)</div>
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="40%">Item Pekerjaan</th>
                    <th width="10%">Qty</th>
                    <th width="10%">Satuan</th>
                    <th width="17.5%">Harga Satuan</th>
                    <th width="17.5%">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($project->projectDetails as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ e($detail->item_name) }}</td>
                    <td class="text-right">{{ number_format($detail->quantity, 2, ',', '.') }}</td>
                    <td>{{ e($detail->unit) }}</td>
                    <td class="text-right">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->total_price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="5" class="text-right"><strong>TOTAL PROJECT DETAILS</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($project->projectDetails->sum('total_price'), 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    @endif

    <!-- PEMASUKAN -->
    @if($project->incomes->count() > 0)
    <div class="section">
        <div class="section-title">PEMASUKAN</div>
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="40%">Nama Item</th>
                    <th width="15%">Qty</th>
                    <th width="15%">Tanggal</th>
                    <th width="25%">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($project->incomes as $index => $income)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ e($income->item_name) }}</td>
                    <td class="text-right">{{ number_format($income->quantity, 2, ',', '.') }} {{ e($income->unit) }}</td>
                    <td class="text-center">{{ $income->income_date->format('d/m/Y') }}</td>
                    <td class="text-right">Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="4" class="text-right"><strong>TOTAL PEMASUKAN</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($project->incomes->sum('amount'), 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    @endif

    <!-- PENGELUARAN -->
    @php
        $expenseCategories = [
            'Material' => 'PENGELUARAN - MATERIAL',
            'Alat Kerja' => 'PENGELUARAN - ALAT KERJA',
            'Upah Pekerja' => 'PENGELUARAN - UPAH PEKERJA',
            'Operasional' => 'PENGELUARAN - OPERASIONAL',
            'Tambahan' => 'PENGELUARAN - TAMBAHAN',
        ];
    @endphp

    @foreach($expenseCategories as $categoryName => $title)
        @php
            $expenses = $project->expenses()->whereHas('category', fn($q) => $q->where('category_name', $categoryName))->get();
        @endphp
        @if($expenses->count() > 0)
        <div class="section">
            <div class="section-title">{{ $title }}</div>
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="35%">Nama Item</th>
                        <th width="12%">Qty</th>
                        <th width="15%">Tanggal</th>
                        <th width="18%">Vendor</th>
                        <th width="15%">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $index => $expense)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ e($expense->item_name ?? $expense->expense_name) }}</td>
                        <td class="text-right">{{ number_format($expense->quantity ?? 0, 2, ',', '.') }} {{ e($expense->unit ?? '') }}</td>
                        <td class="text-center">{{ $expense->expense_date->format('d/m/Y') }}</td>
                        <td>{{ e($expense->vendor_name ?? '-') }}</td>
                        <td class="text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="5" class="text-right"><strong>TOTAL {{ strtoupper($categoryName) }}</strong></td>
                        <td class="text-right"><strong>Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
        @endif
    @endforeach

    <!-- RINGKASAN KEUANGAN (Admin Only) -->
    @if($isAdmin ?? true)
    <div class="section">
        <div class="section-title">RINGKASAN KEUANGAN</div>
        @php
            $totalProjectDetails = $project->projectDetails->sum('total_price');
            $totalIncomes = $project->incomes->sum('amount');
            $totalMaterial = $project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Material'))->sum('amount');
            $totalAlatKerja = $project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Alat Kerja'))->sum('amount');
            $totalUpahPekerja = $project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Upah Pekerja'))->sum('amount');
            $totalOperasional = $project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Operasional'))->sum('amount');
            $totalTambahan = $project->expenses()->whereHas('category', fn($q) => $q->where('category_name', 'Tambahan'))->sum('amount');
            $totalExpenses = $totalMaterial + $totalAlatKerja + $totalUpahPekerja + $totalOperasional + $totalTambahan;
            $grossProfit = $totalIncomes - $totalExpenses;
            $profitMargin = $totalIncomes > 0 ? ($grossProfit / $totalIncomes) * 100 : 0;
        @endphp

        <div class="summary-box">
            <div class="summary-item">
                <span>Nilai Kontrak:</span>
                <span>Rp {{ number_format($project->total_value, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span>Total Project Details (RAB):</span>
                <span>Rp {{ number_format($totalProjectDetails, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item highlight">
                <span>Total Pemasukan Diterima:</span>
                <span>Rp {{ number_format($totalIncomes, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span>Total Pengeluaran:</span>
                <span>Rp {{ number_format($totalExpenses, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item" style="padding-left: 20px;">
                <span>- Material:</span>
                <span>Rp {{ number_format($totalMaterial, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item" style="padding-left: 20px;">
                <span>- Alat Kerja:</span>
                <span>Rp {{ number_format($totalAlatKerja, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item" style="padding-left: 20px;">
                <span>- Upah Pekerja:</span>
                <span>Rp {{ number_format($totalUpahPekerja, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item" style="padding-left: 20px;">
                <span>- Operasional:</span>
                <span>Rp {{ number_format($totalOperasional, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item" style="padding-left: 20px;">
                <span>- Tambahan:</span>
                <span>Rp {{ number_format($totalTambahan, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item highlight" style="border-top: 2px solid #3B82F6; margin-top: 10px; padding-top: 10px;">
                <span>LABA KOTOR:</span>
                <span>Rp {{ number_format($grossProfit, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item highlight">
                <span>MARGIN KEUNTUNGAN:</span>
                <span>{{ number_format($profitMargin, 2, ',', '.') }}%</span>
            </div>
        </div>
    </div>
    @endif

    <!-- FOOTER -->
    <div style="margin-top: 30px; text-align: center; color: #666; font-size: 8pt; border-top: 1px solid #E2E8F0; padding-top: 10px;">
        <p>Laporan ini digenerate otomatis pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
