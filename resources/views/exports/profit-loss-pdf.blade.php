<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Laba Rugi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #333;
            padding: 30px 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #4F46E5;
        }

        .header h1 {
            font-size: 20px;
            color: #4F46E5;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 11px;
            color: #666;
        }

        .meta-info {
            margin-bottom: 20px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background-color: #4F46E5;
            color: white;
        }

        th, td {
            padding: 10px 12px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 9px;
        }

        th {
            font-weight: bold;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #f5f5f5;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .profit {
            color: #059669;
            font-weight: bold;
        }

        .loss {
            color: #DC2626;
            font-weight: bold;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }

        .badge-success {
            background-color: #D1FAE5;
            color: #065F46;
        }

        .badge-info {
            background-color: #DBEAFE;
            color: #1E40AF;
        }

        .badge-warning {
            background-color: #FEF3C7;
            color: #92400E;
        }

        .badge-danger {
            background-color: #FEE2E2;
            color: #991B1B;
        }

        .badge-gray {
            background-color: #F3F4F6;
            color: #374151;
        }

        .summary {
            margin-top: 25px;
            padding: 20px;
            background-color: #F9FAFB;
            border: 1px solid #E5E7EB;
            border-radius: 5px;
        }

        .summary table {
            width: 100%;
            border: none;
        }

        .summary td {
            border: none;
            padding: 8px 10px;
        }

        .summary .label {
            font-weight: bold;
            width: 70%;
        }

        .summary .value {
            text-align: right;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN LABA RUGI</h1>
        <p>Laporan Profitabilitas Proyek</p>
    </div>

    <div class="meta-info">
        <p><strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }}</p>
        <p><strong>Total Proyek:</strong> {{ $data->count() }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="10%">Kode</th>
                <th width="20%">Nama Proyek</th>
                <th width="15%">Klien</th>
                <th width="8%">Status</th>
                <th width="11%" class="text-right">Pendapatan</th>
                <th width="11%" class="text-right">Pengeluaran</th>
                <th width="11%" class="text-right">Laba Kotor</th>
                <th width="7%" class="text-right">Margin</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $profitLoss)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $profitLoss->project?->project_code ?? '-' }}</td>
                <td>{{ $profitLoss->project?->project_name ?? '-' }}</td>
                <td>{{ $profitLoss->project?->client_name ?? '-' }}</td>
                <td class="text-center">
                    @php
                        $status = $profitLoss->project?->status;
                        $statusLabel = match($status) {
                            'draft' => 'Draf',
                            'active' => 'Aktif',
                            'on_hold' => 'Ditunda',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            default => '-'
                        };
                        $badgeClass = match($status) {
                            'active' => 'badge-success',
                            'completed' => 'badge-info',
                            'on_hold' => 'badge-warning',
                            'cancelled' => 'badge-danger',
                            default => 'badge-gray'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                </td>
                <td class="text-right">Rp {{ number_format($profitLoss->total_revenue, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($profitLoss->total_expenses, 0, ',', '.') }}</td>
                <td class="text-right {{ $profitLoss->gross_profit >= 0 ? 'profit' : 'loss' }}">
                    Rp {{ number_format($profitLoss->gross_profit, 0, ',', '.') }}
                </td>
                <td class="text-right {{ $profitLoss->profit_margin >= 0 ? 'profit' : 'loss' }}">
                    {{ number_format((float) $profitLoss->profit_margin, 2) }}%
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <td class="label">Total Pendapatan:</td>
                <td class="value">Rp {{ number_format($data->sum('total_revenue'), 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Total Pengeluaran:</td>
                <td class="value">Rp {{ number_format($data->sum('total_expenses'), 0, ',', '.') }}</td>
            </tr>
            <tr style="border-top: 2px solid #4F46E5;">
                <td class="label">Total Laba Kotor:</td>
                <td class="value {{ $data->sum('gross_profit') >= 0 ? 'profit' : 'loss' }}">
                    Rp {{ number_format($data->sum('gross_profit'), 0, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        @php
            $siteName = \App\Models\Setting::first()->site_name ?? 'Laporan Laba Rugi Proyek';
        @endphp
        <p>&copy; {{ now()->year }} - {{ $siteName }}</p>
    </div>
</body>
</html>
