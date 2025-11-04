<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Pengeluaran Upah Pekerja {{ e($project->project_code) }}</title>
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
        <h1>PENGELUARAN UPAH PEKERJA</h1>
        <p><strong>{{ e($project->project_name ?? 'N/A') }}</strong></p>
        <p>Kode: {{ e($project->project_code ?? 'N/A') }} | Klien: {{ e($project->client_name ?? 'N/A') }}</p>
        <p>Tanggal Cetak: {{ $date }}</p>
    </div>

    <!-- DATA PENGELUARAN UPAH PEKERJA -->
    @if($expenses->count() > 0)
    <div class="section">
        <div class="section-title">RINCIAN PENGELUARAN UPAH PEKERJA</div>
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="30%">Nama Item</th>
                    <th width="10%">Qty</th>
                    <th width="8%">Satuan</th>
                    <th width="15%">Harga Satuan</th>
                    <th width="15%">Total</th>
                    <th width="10%">Tanggal</th>
                    <th width="17%">Vendor</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $index => $expense)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        {{ e($expense->item_name) }}
                        @if($expense->description)
                            <br><small style="color: #666;">{{ e($expense->description) }}</small>
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($expense->quantity, 2, ',', '.') }}</td>
                    <td>{{ e($expense->unit) }}</td>
                    <td class="text-right">Rp {{ number_format($expense->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $expense->expense_date->format('d/m/Y') }}</td>
                    <td>{{ e($expense->vendor_name ?? '-') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="5" class="text-right"><strong>TOTAL PENGELUARAN UPAH PEKERJA</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}</strong></td>
                    <td colspan="2"></td>
                </tr>
            </tbody>
        </table>
    </div>
    @else
    <div class="section">
        <div class="section-title">RINCIAN PENGELUARAN UPAH PEKERJA</div>
        <p style="text-align: center; color: #666; padding: 20px;">Belum ada data pengeluaran upah pekerja</p>
    </div>
    @endif

    <!-- RINGKASAN -->
    <div class="section">
        <div class="section-title">RINGKASAN</div>
        <table class="info-table">
            <tr>
                <td>Jumlah Item Upah Pekerja</td>
                <td>{{ $expenses->count() }} item</td>
            </tr>
            <tr>
                <td>Total Pengeluaran Upah Pekerja</td>
                <td><strong>Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <!-- FOOTER -->
    <div style="margin-top: 30px; text-align: center; color: #666; font-size: 8pt; border-top: 1px solid #E2E8F0; padding-top: 10px;">
        <p>Laporan ini digenerate otomatis pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
