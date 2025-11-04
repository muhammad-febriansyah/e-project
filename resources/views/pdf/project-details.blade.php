<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Detail Proyek {{ e($project->project_code) }}</title>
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
        <h1>DETAIL PROYEK (RAB)</h1>
        <p><strong>{{ e($project->project_name ?? 'N/A') }}</strong></p>
        <p>Kode: {{ e($project->project_code ?? 'N/A') }} | Klien: {{ e($project->client_name ?? 'N/A') }}</p>
        <p>Tanggal Cetak: {{ $date }}</p>
    </div>

    <!-- INFO PROYEK SINGKAT -->
    <div class="section">
        <div class="section-title">INFORMASI PROYEK</div>
        <table class="info-table">
            <tr>
                <td>Nilai Kontrak</td>
                <td>Rp {{ number_format($project->total_value, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Periode</td>
                <td>{{ $project->start_date ? $project->start_date->format('d/m/Y') : 'N/A' }} - {{ $project->end_date ? $project->end_date->format('d/m/Y') : 'N/A' }}</td>
            </tr>
            <tr>
                <td>Durasi</td>
                <td>{{ $project->duration_days }} hari</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>{{ match($project->status) {
                    'draft' => 'Draf',
                    'active' => 'Aktif',
                    'on_hold' => 'Ditunda',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                    default => '-'
                } }}</td>
            </tr>
        </table>
    </div>

    <!-- PROJECT DETAILS (RAB) -->
    @if($projectDetails->count() > 0)
    <div class="section">
        <div class="section-title">RINCIAN ANGGARAN BIAYA (RAB)</div>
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
                @foreach($projectDetails as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        {{ e($detail->item_name) }}
                        @if($detail->description)
                            <br><small style="color: #666;">{{ e($detail->description) }}</small>
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($detail->quantity, 2, ',', '.') }}</td>
                    <td>{{ e($detail->unit) }}</td>
                    <td class="text-right">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->total_price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="5" class="text-right"><strong>TOTAL RENCANA ANGGARAN BIAYA</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($projectDetails->sum('total_price'), 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
    @else
    <div class="section">
        <div class="section-title">RINCIAN ANGGARAN BIAYA (RAB)</div>
        <p style="text-align: center; color: #666; padding: 20px;">Belum ada data detail proyek</p>
    </div>
    @endif

    <!-- RINGKASAN -->
    <div class="section">
        <div class="section-title">RINGKASAN</div>
        <table class="info-table">
            <tr>
                <td>Jumlah Item Pekerjaan</td>
                <td>{{ $projectDetails->count() }} item</td>
            </tr>
            <tr>
                <td>Total Nilai RAB</td>
                <td><strong>Rp {{ number_format($projectDetails->sum('total_price'), 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td>Nilai Kontrak</td>
                <td><strong>Rp {{ number_format($project->total_value, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td>Selisih</td>
                <td style="{{ ($project->total_value - $projectDetails->sum('total_price')) >= 0 ? 'color: green;' : 'color: red;' }}">
                    <strong>Rp {{ number_format(($project->total_value - $projectDetails->sum('total_price')), 0, ',', '.') }}</strong>
                </td>
            </tr>
        </table>
    </div>

    <!-- FOOTER -->
    <div style="margin-top: 30px; text-align: center; color: #666; font-size: 8pt; border-top: 1px solid #E2E8F0; padding-top: 10px;">
        <p>Laporan ini digenerate otomatis pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
