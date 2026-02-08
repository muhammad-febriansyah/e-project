<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Kas {{ $month }} {{ $year }}</title>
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
        .section-title.income {
            background-color: #10B981;
        }
        .section-title.expense {
            background-color: #EF4444;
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
        .nowrap {
            white-space: nowrap;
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
        .positive {
            color: #10B981;
        }
        .negative {
            color: #EF4444;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <h1>LAPORAN KAS</h1>
        <p><strong>Periode: {{ $month }} {{ $year }}</strong></p>
        <p>Tanggal Cetak: {{ $date }}</p>
    </div>

    <!-- PEMASUKAN KANTOR -->
    <div class="section">
        <div class="section-title income">PEMASUKAN KANTOR</div>
        @if($incomes->count() > 0)
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="12%">Tanggal</th>
                    <th width="35%">Uraian</th>
                    <th width="23%">Nilai</th>
                    <th width="25%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($incomes as $index => $income)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center nowrap">{{ $income->date->format('d/m/Y') }}</td>
                    <td>{{ e($income->description) }}</td>
                    <td class="text-right nowrap">Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                    <td>{{ e($income->notes ?? '-') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>TOTAL PEMASUKAN</strong></td>
                    <td class="text-right nowrap"><strong>Rp {{ number_format($incomes->sum('amount'), 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        @else
        <p>Tidak ada data pemasukan untuk periode ini.</p>
        @endif
    </div>

    <!-- PENGELUARAN KANTOR -->
    <div class="section">
        <div class="section-title expense">PENGELUARAN KANTOR</div>
        @if($expenses->count() > 0)
        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="12%">Tanggal</th>
                    <th width="35%">Uraian</th>
                    <th width="23%">Nilai</th>
                    <th width="25%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $index => $expense)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center nowrap">{{ $expense->date->format('d/m/Y') }}</td>
                    <td>{{ e($expense->description) }}</td>
                    <td class="text-right nowrap">Rp {{ number_format($expense->amount, 0, ',', '.') }}</td>
                    <td>{{ e($expense->notes ?? '-') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>TOTAL PENGELUARAN</strong></td>
                    <td class="text-right nowrap"><strong>Rp {{ number_format($expenses->sum('amount'), 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        @else
        <p>Tidak ada data pengeluaran untuk periode ini.</p>
        @endif
    </div>

    <!-- RINGKASAN -->
    @php
        $totalIncome = $incomes->sum('amount');
        $totalExpense = $expenses->sum('amount');
        $saldo = $totalIncome - $totalExpense;
    @endphp
    <div class="section">
        <div class="section-title">RINGKASAN KAS</div>
        <div class="summary-box">
            <div class="summary-item">
                <span>Total Pemasukan:</span>
                <span class="positive">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span>Total Pengeluaran:</span>
                <span class="negative">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item highlight" style="border-top: 2px solid #3B82F6; margin-top: 10px; padding-top: 10px;">
                <span>SALDO:</span>
                <span class="{{ $saldo >= 0 ? 'positive' : 'negative' }}">Rp {{ number_format($saldo, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div style="margin-top: 30px; text-align: center; color: #666; font-size: 8pt; border-top: 1px solid #E2E8F0; padding-top: 10px;">
        <p>Laporan ini digenerate otomatis pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
