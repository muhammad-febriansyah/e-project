<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Pemasukan - {{ e($project->project_code) }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 16px; border-bottom: 2px solid #3B82F6; padding-bottom: 8px; }
        .header h1 { margin: 0; color: #3B82F6; font-size: 16pt; }
        .header p { margin: 4px 0; color: #444; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #E5E7EB; padding: 6px 8px; }
        th { background: #F3F4F6; text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .section-title { background: #E5E7EB; padding: 6px 8px; font-weight: bold; margin: 12px 0 6px; }
    </style>
    </head>
<body>
    <div class="header">
        <h1>LAPORAN PEMASUKAN</h1>
        <p><strong>{{ e($project->project_name) }}</strong> ({{ e($project->project_code) }})</p>
        <p>Jenis: {{ $filterType === 'all' ? 'Semua' : ($filterType === 'progress' ? 'Progress' : 'Pencairan Project') }} | Tanggal cetak: {{ $date }}</p>
    </div>

    <div class="section-title">Rincian Pemasukan</div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="30%">Nama Item</th>
                <th width="10%">Jenis</th>
                <th width="10%">Qty</th>
                <th width="10%">Satuan</th>
                <th width="15%">Tanggal</th>
                <th width="20%">Total</th>
            </tr>
        </thead>
        <tbody>
            @php $sum = 0; @endphp
            @forelse($incomes as $i => $income)
                @php $sum += $income->amount; @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ e($income->item_name) }}</td>
                    <td>{{ $income->type === 'pencairan' ? 'Pencairan' : 'Progress' }}</td>
                    <td class="text-right">{{ number_format($income->quantity, 2, ',', '.') }}</td>
                    <td>{{ e($income->unit) }}</td>
                    <td class="text-center">{{ $income->income_date?->format('d/m/Y') }}</td>
                    <td class="text-right">Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data pemasukan.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="6" class="text-right"><strong>Total</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($sum, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>

