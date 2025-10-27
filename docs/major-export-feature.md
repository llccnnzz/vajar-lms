# Major Export Feature

## Overview
Fitur export Excel untuk master data jurusan yang mengikuti pola konsisten dengan export master data lainnya.

## Components

### 1. Export Class
- **File**: `app/Exports/MajorExport.php`
- **Function**: Mengatur format dan data export Excel untuk jurusan

### 2. Controller Method
- **File**: `app/Http/Controllers/Major/MajorController.php`
- **Method**: `export()`
- **Route**: `majors.export`

### 3. View Integration
- **File**: `resources/views/major/index.blade.php`
- **Button**: Tombol "Export Excel" dengan permission check

## Export Format

### Headers
- No
- Nama Jurusan
- Singkatan
- Status

### Data Mapping
- **No**: Nomor urut (auto increment)
- **Nama Jurusan**: `$major->name`
- **Singkatan**: `$major->short_name`
- **Status**: "Aktif" atau "Tidak Aktif" berdasarkan `$major->status`

### Styling
- **Header**: Background biru (#4472C4) dengan teks putih dan bold
- **Column Widths**:
  - A (No): 5
  - B (Nama Jurusan): 30
  - C (Singkatan): 15
  - D (Status): 12

## Usage

### Access Export
1. Login sebagai Administrator
2. Navigate ke Master Data > Jurusan
3. Klik tombol "Export Excel" (hijau dengan icon download)

### Permission Required
- `read-majors`: Diperlukan untuk mengakses fitur export

### File Naming
- Format: `data-jurusan-YYYY-MM-DD-HH-mm-ss.xlsx`
- Example: `data-jurusan-2024-01-15-14-30-25.xlsx`

## Implementation Details

### Export Class Structure
```php
class MajorExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Major::orderBy('created_at', 'DESC')->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Nama Jurusan', 'Singkatan', 'Status',
            'Tanggal Dibuat', 'Tanggal Diperbarui'
        ];
    }

    public function map($major): array
    {
        // Data mapping logic
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
    }

    public function columnWidths(): array
    {
        // Column width settings
    }
}
```

### Controller Integration
```php
public function export()
{
    return Excel::download(new MajorExport, 'data-jurusan-' . date('Y-m-d-H-i-s') . '.xlsx');
}
```

### Route Configuration
```php
Route::get('export', [MajorController::class, 'export'])->name('majors.export');
```

### View Integration
```html
@can('read-majors')
    <a href="{{ route('majors.export') }}" class="btn btn-success waves-effect waves-light">
        <i class="fa fa-download"></i> Export Excel
    </a>
@endcan
```

## Consistency with Other Exports

### Following TeacherExport Pattern
- Same interface implementations
- Consistent styling (blue header #4472C4)
- Same column width approach
- Similar data formatting
- Consistent file naming pattern

### Key Differences
- **Data Source**: Major model instead of Teacher
- **Fields**: Different field mapping for major-specific data
- **Relationships**: No relationship loading (Major is simple model)
- **File Name**: `data-jurusan-` prefix instead of teacher-specific

## Benefits

### 1. Data Portability
- Export data dalam format Excel yang mudah dibaca
- Dapat dibuka di berbagai aplikasi spreadsheet

### 2. Reporting
- Membuat laporan master data jurusan
- Backup data dalam format yang terstruktur

### 3. Integration
- Konsisten dengan sistem export lainnya
- Mengikuti pola yang sudah established

### 4. User Experience
- Tombol export yang mudah diakses
- Permission-based access control
- Visual feedback dengan icon yang jelas

## Technical Requirements

### Dependencies
- `maatwebsite/excel` package
- `PhpOffice/PhpSpreadsheet` for styling
- Laravel Excel facade

### Database
- `majors` table dengan fields:
  - `id`, `name`, `short_name`, `status`
  - `created_at`, `updated_at`

### Permissions
- `read-majors`: Required untuk akses export

## Error Handling

### No Data
- Export akan tetap berjalan meskipun tidak ada data
- File Excel akan berisi header saja

### Permission Denied
- Tombol export tidak akan muncul jika user tidak memiliki permission
- Route akan return 403 jika diakses tanpa permission

### File Generation
- Laravel Excel menangani error generation secara otomatis
- File akan ter-download langsung ke browser

## Future Enhancements

### Possible Improvements
1. **Filter Export**: Export berdasarkan status aktif/tidak aktif
2. **Date Range**: Export berdasarkan range tanggal tertentu
3. **Custom Fields**: Pilihan field yang akan di-export
4. **Multiple Formats**: Support untuk CSV, PDF, dll
5. **Scheduled Export**: Export otomatis berdasarkan jadwal

### Integration Opportunities
1. **Bulk Operations**: Integrasi dengan bulk delete/update
2. **Notification**: Notifikasi setelah export selesai
3. **History**: Log export history untuk audit
4. **Template**: Custom template untuk export format
