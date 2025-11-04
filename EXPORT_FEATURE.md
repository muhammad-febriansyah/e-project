# Fitur Export Laporan Laba Rugi

## Deskripsi
Fitur export Excel dan PDF telah ditambahkan ke halaman Laporan Laba Rugi untuk memudahkan ekspor data laporan.

## Fitur yang Tersedia

### 1. Export Excel
- **Lokasi**: Tombol "Export Excel" di header table
- **Format**: .xlsx
- **Fitur**:
  - Export semua data yang terfilter
  - Header berwarna (indigo background)
  - Kolom dengan lebar yang disesuaikan
  - Format mata uang Rupiah
  - Automatic column widths

### 2. Export PDF
- **Lokasi**: Tombol "Export PDF" di header table
- **Format**: .pdf
- **Orientasi**: Landscape (A4)
- **Fitur**:
  - Export semua data yang terfilter
  - Design profesional dengan header dan footer
  - Format mata uang Rupiah
  - Color coding untuk profit/loss
  - Summary total di bagian bawah
  - Badge status proyek berwarna

## Cara Menggunakan

### Export Semua Data (dengan Filter)
1. Buka halaman **Laporan Laba Rugi**
2. (Opsional) Terapkan filter sesuai kebutuhan
3. Klik tombol **"Export Excel"** atau **"Export PDF"** di header table
4. File akan otomatis terunduh dengan format nama:
   - Excel: `laporan-laba-rugi-YYYY-MM-DD.xlsx`
   - PDF: `laporan-laba-rugi-YYYY-MM-DD.pdf`

## File yang Terkait

### 1. Export Class (Excel)
- **Path**: `app/Exports/ProjectProfitLossExport.php`
- **Package**: maatwebsite/excel

### 2. View Template (PDF)
- **Path**: `resources/views/exports/profit-loss-pdf.blade.php`
- **Package**: barryvdh/laravel-dompdf

### 3. List Page File (Filament 4)
- **Path**: `app/Filament/Resources/ProjectProfitLossResource/Pages/ListProjectProfitLosses.php`
- **Actions**: Header actions untuk export di getHeaderActions() method

## Package yang Digunakan

### Laravel Excel (maatwebsite/excel)
```bash
composer require maatwebsite/excel
```

### Laravel DomPDF (barryvdh/laravel-dompdf)
```bash
composer require barryvdh/laravel-dompdf
```

## Testing

Test unit telah dibuat untuk memastikan fitur export berfungsi dengan baik:

```bash
php artisan test --filter=ProjectProfitLossExportTest
```

**Test Coverage:**
- ✓ Excel export instantiation
- ✓ Excel export collection
- ✓ Excel export headings
- ✓ PDF view exists
- ✓ PDF view rendering

## Catatan Teknis

### Filament 4 Compatibility
- Export actions ditambahkan di **Page class** (`ListProjectProfitLosses.php`) bukan di Resource
- Menggunakan method `getHeaderActions()` untuk menambahkan tombol export
- Akses filtered query menggunakan `$this->getFilteredTableQuery()`

### Excel Export
- Menggunakan trait: `FromCollection`, `WithHeadings`, `WithMapping`, `WithStyles`, `WithColumnWidths`, `WithTitle`
- Mendukung query filtering dari Filament Table
- Format angka otomatis untuk currency

### PDF Export
- Menggunakan DomPDF engine
- Font: DejaVu Sans (support Unicode/Indonesian)
- Responsive table layout
- Inline CSS untuk styling

## Troubleshooting

### Issue: PDF tidak ter-generate
**Solusi**: Pastikan package DomPDF sudah ter-install dengan benar
```bash
composer require barryvdh/laravel-dompdf
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### Issue: Excel file kosong
**Solusi**: Pastikan query menggunakan eager loading untuk relasi
```php
$query->with('project')->get();
```

### Issue: Memory limit exceeded
**Solusi**: Untuk dataset besar, tingkatkan memory limit di php.ini atau gunakan chunking

## Future Improvements

Beberapa ide untuk pengembangan lebih lanjut:
- [ ] Export dengan chart/grafik
- [ ] Scheduled export (auto email report)
- [ ] Export format lain (CSV, Word)
- [ ] Custom template untuk PDF
- [ ] Batch export multiple projects
- [ ] Export dengan logo perusahaan

## Changelog

**v1.0.0** (2025-10-16)
- Initial release
- Excel export dengan styling
- PDF export dengan design profesional
- Filter support
- Unit tests

---

Dibuat pada: 2025-10-16
Terakhir diupdate: 2025-10-16
