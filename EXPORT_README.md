# 📊 Export Laporan Laba Rugi - Quick Guide

## ✨ Fitur

Fitur export Excel dan PDF telah ditambahkan ke halaman **Laporan Laba Rugi** dengan support penuh untuk **Filament 4**.

### 📥 Export Excel
- Format: `.xlsx`
- Tombol: **Export Excel** (hijau) di header
- Fitur: Header styling, format rupiah, column width optimal

### 📄 Export PDF
- Format: `.pdf`
- Tombol: **Export PDF** (merah) di header
- Fitur: Professional design, landscape mode, color-coded profit/loss

---

## 🚀 Cara Menggunakan

1. Buka halaman **Laporan Laba Rugi** di Filament
2. (Opsional) Terapkan **filter** untuk data tertentu
3. Klik tombol **Export Excel** atau **Export PDF**
4. File akan otomatis terdownload

### 📁 Format Nama File
```
laporan-laba-rugi-2025-10-16.xlsx
laporan-laba-rugi-2025-10-16.pdf
```

---

## 📂 File Structure

```
app/
├── Exports/
│   └── ProjectProfitLossExport.php          # Excel export class
├── Filament/
│   └── Resources/
│       └── ProjectProfitLossResource/
│           └── Pages/
│               └── ListProjectProfitLosses.php   # Export actions here
resources/
└── views/
    └── exports/
        └── profit-loss-pdf.blade.php        # PDF template
```

---

## 🔧 Implementasi Teknis (Filament 4)

### Header Actions di List Page

File: `app/Filament/Resources/ProjectProfitLossResource/Pages/ListProjectProfitLosses.php`

```php
protected function getHeaderActions(): array
{
    return [
        Actions\Action::make('export_excel')
            ->label('Export Excel')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('success')
            ->action(function () {
                $query = $this->getFilteredTableQuery();
                return Excel::download(
                    new ProjectProfitLossExport($query),
                    'laporan-laba-rugi-' . now()->format('Y-m-d') . '.xlsx'
                );
            }),
        Actions\Action::make('export_pdf')
            ->label('Export PDF')
            ->icon('heroicon-o-document-arrow-down')
            ->color('danger')
            ->action(function () {
                $query = $this->getFilteredTableQuery();
                $data = $query->with('project')->get();
                $pdf = Pdf::loadView('exports.profit-loss-pdf', ['data' => $data])
                    ->setPaper('a4', 'landscape');
                return response()->streamDownload(function () use ($pdf) {
                    echo $pdf->output();
                }, 'laporan-laba-rugi-' . now()->format('Y-m-d') . '.pdf');
            }),
    ];
}
```

### Key Points (Filament 4)
- ✅ Export actions di **Page class**, bukan Resource
- ✅ Method: `getHeaderActions()`
- ✅ Query: `$this->getFilteredTableQuery()`
- ✅ Support untuk filter yang aktif

---

## 📦 Package Requirements

```bash
composer require maatwebsite/excel
composer require barryvdh/laravel-dompdf
```

---

## ✅ Testing

Run tests untuk memastikan semua berfungsi:

```bash
php artisan test --filter=ProjectProfitLossExportTest
```

**Test Results:**
- ✓ Excel export instantiation
- ✓ Excel export collection
- ✓ Excel export headings
- ✓ PDF view exists
- ✓ PDF view rendering

---

## 🎨 Preview

### Excel Export
- Header dengan background indigo
- Format currency otomatis (Rupiah)
- Status proyek dalam Bahasa Indonesia
- Column width optimal

### PDF Export
- Professional header & footer
- Color coding: Hijau (profit), Merah (loss)
- Badge status proyek berwarna
- Summary totals di bagian bawah
- Ready to print (A4 landscape)

---

## 💡 Tips

1. **Filter sebelum export** untuk mendapatkan data yang spesifik
2. **Excel** cocok untuk analisis data lebih lanjut
3. **PDF** cocok untuk presentasi atau print
4. File naming otomatis dengan timestamp

---

## 📞 Support

Jika ada issue atau pertanyaan:
1. Check dokumentasi lengkap di `EXPORT_FEATURE.md`
2. Run tests untuk verifikasi
3. Clear cache: `php artisan optimize:clear`

---

**Version:** 1.0.0
**Filament:** v4.x
**Laravel:** v11.x
**Last Updated:** 2025-10-16
