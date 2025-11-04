<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Pencairan Proyek - {{ e($project->project_code) }}</title>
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
        <h1>LAPORAN PENCAIRAN PROYEK</h1>
        <p><strong>{{ e($project->project_name) }}</strong> ({{ e($project->project_code) }})</p>
        <p>Tanggal cetak: {{ $date }}</p>
    </div>

    <div class="section-title">Rincian Pencairan</div>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Item</th>
                <th width="10%">Qty</th>
                <th width="10%">Satuan</th>
                <th width="15%">Harga Satuan</th>
                <th width="15%">Total</th>
                <th width="10%">Tanggal</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $sum = 0; @endphp
            @forelse($disbursements as $i => $disbursement)
                @php $sum += $disbursement->amount; @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ e($disbursement->item_name) }}</td>
                    <td class="text-right">{{ number_format($disbursement->quantity, 2, ',', '.') }}</td>
                    <td>{{ e($disbursement->unit) }}</td>
                    <td class="text-right">Rp {{ number_format($disbursement->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($disbursement->amount, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $disbursement->income_date?->format('d/m/Y') }}</td>
                    <td class="text-center">{{ $disbursement->status === 'received' ? 'Diterima' : 'Pending' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data pencairan.</td>
                </tr>
            @endforelse
            <tr>
                <td colspan="5" class="text-right"><strong>Total</strong></td>
                <td colspan="3" class="text-right"><strong>Rp {{ number_format($sum, 0, ',', '.') }}</strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>

