<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class TeacherImportSheets implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithTitle
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return new Collection([
            '', '', '', '', '', '', '', '', '', '', ''
        ]);
    }

    public function map($roq): array
    {
        return [
            '', '', '', '', '', '', '', '', '', '', ''
        ];
    }

    public function headings(): array
    {
        return [
            'NUPTK / NIK',
            'Nama Lengkap (Gelar)',
            'Jenis Kelamin (L/P)',
            'Email',
            'Nomor Telepon',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Tahun Masuk',
            'Pendidikan Terakhir',
            'Alamat',
            'ID Jabatan'
        ];
    }

    public function title(): string
    {
        return 'Data Guru';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Style header with green background
                $event->sheet->getDelegate()->getStyle('A1:K1')
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFE2EFDA');
                
                $event->sheet->getDelegate()->getStyle('A1:K1')
                    ->getFont()
                    ->setBold(true);
                
                // Add example data
                $event->sheet->setCellValue('A2', '1234567890123456');  // NUPTK/NIK (REQUIRED)
                $event->sheet->setCellValue('B2', 'Budi Santoso, S.Pd');  // Nama Lengkap (REQUIRED)
                $event->sheet->setCellValue('C2', 'L');  // Jenis Kelamin (REQUIRED: L/P)
                $event->sheet->setCellValue('D2', 'budi.santoso@teacher.com');  // Email (REQUIRED & UNIQUE)
                $event->sheet->setCellValue('E2', '081234567890');  // Nomor Telepon
                $event->sheet->setCellValue('F2', 'Jakarta');  // Tempat Lahir
                $event->sheet->setCellValue('G2', Date::stringToExcel('1985-05-15'));  // Tanggal Lahir (format: YYYY-MM-DD)
                $event->sheet->setCellValue('H2', '2010');  // Tahun Masuk
                $event->sheet->setCellValue('I2', 'S2');  // Pendidikan Terakhir
                $event->sheet->setCellValue('J2', 'Jl. Pendidikan No. 10, Jakarta');  // Alamat
                $event->sheet->setCellValue('K2', '1');  // ID Jabatan (lihat sheet Jabatan)
                
                // Style example row with light gray background
                $event->sheet->getDelegate()->getStyle('A2:K2')
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFF9F9F9');

                $event->sheet->getDelegate()->getStyle('G:G')
                    ->getNumberFormat()
                    ->setFormatCode('yyyy-mm-dd');
                
                // Add separator and detailed instructions (starting from row 10)
                $event->sheet->setCellValue('B10', '════════════════════════════════════════════════════════════════════════════════');
                $event->sheet->setCellValue('B11', 'INSTRUKSI IMPORT DATA GURU:');
                $event->sheet->mergeCells('B11:K11');
                
                $event->sheet->setCellValue('B13', 'KOLOM WAJIB DIISI:');
                $event->sheet->setCellValue('B14', '  • NUPTK / NIK = Nomor unik guru (akan jadi username & password default)');
                $event->sheet->setCellValue('B15', '  • Nama Lengkap (Gelar) = Nama lengkap guru beserta gelar');
                $event->sheet->setCellValue('B16', '  • Jenis Kelamin = Hanya "L" (Laki-laki) atau "P" (Perempuan)');
                $event->sheet->setCellValue('B17', '  • Email = Email valid dan UNIK (tidak boleh duplikat)');
                $event->sheet->setCellValue('B18', '  • Nomor Telepon = Nomor HP guru');
                $event->sheet->setCellValue('B19', '  • Tempat Lahir = Tempat lahir guru');
                $event->sheet->setCellValue('B20', '  • Tanggal Lahir = Format: YYYY-MM-DD (1985-05-15)');
                $event->sheet->setCellValue('B21', '  • Tahun Masuk = Tahun mulai mengajar (contoh: 2010)');
                $event->sheet->setCellValue('B22', '  • Pendidikan Terakhir = Pendidikan terakhir guru (contoh: S1, S2, S3)');
                $event->sheet->setCellValue('B23', '  • Alamat = Alamat lengkap guru');
                $event->sheet->setCellValue('B24', '  • ID Jabatan = ID Jabatan (lihat sheet "Jabatan" untuk referensi)');
                
                $event->sheet->setCellValue('B26', 'CARA IMPORT:');
                $event->sheet->setCellValue('B27', '  1. Cek pada sheet "Jabatan" untuk mendapatkan ID Jabatan yang valid');
                $event->sheet->setCellValue('B28', '  2. Isi data guru mulai dari baris 2 (atau baris 3, 4, dst)');
                $event->sheet->setCellValue('B29', '  3. Pastikan semua kolom WAJIB sudah terisi');
                $event->sheet->setCellValue('B30', '  4. Simpan file Excel ini');
                $event->sheet->setCellValue('B31', '  5. Buka halaman Data Guru → Klik "Import Guru"');
                $event->sheet->setCellValue('B32', '  6. Upload file Excel → Klik "Import"');
                $event->sheet->setCellValue('B33', '  7. Tunggu proses selesai dan cek notifikasi');
                
                $event->sheet->setCellValue('B35', 'CATATAN PENTING:');
                $event->sheet->setCellValue('B36', '  ✓ Jika NUPTK/NIK SUDAH ADA → Data akan DIUPDATE');
                $event->sheet->setCellValue('B37', '  ✓ Jika NUPTK/NIK BARU → Data akan DITAMBAHKAN');
                $event->sheet->setCellValue('B38', '  ✓ Username default = NUPTK/NIK');
                $event->sheet->setCellValue('B39', '  ✓ Password default = NUPTK/NIK (guru harus ganti setelah login pertama)');
                $event->sheet->setCellValue('B40', '  ✓ Email harus UNIK (tidak boleh sama dengan guru lain)');
                $event->sheet->setCellValue('B41', '  ✓ Jenis Kelamin: "L" atau "P" (huruf besar)');
                $event->sheet->setCellValue('B42', '  ✓ Format tanggal: YYYY-MM-DD (1985-05-15)');
                $event->sheet->setCellValue('B43', '  ✓ Hapus baris instruksi ini sebelum import, atau biarkan (otomatis di-skip)');
                
                // Style instructions with italic gray text
                $event->sheet->getDelegate()->getStyle('B10:K44')
                    ->getFont()
                    ->setItalic(true)
                    ->getColor()
                    ->setARGB('FF666666');
                
                // Bold for section headers
                foreach ([11, 13, 26, 35] as $row) {
                    $event->sheet->getDelegate()->getStyle('B' . $row)
                        ->getFont()
                        ->setBold(true)
                        ->setItalic(false)
                        ->getColor()
                        ->setARGB('FF000000');
                }
                
                // Set column widths for better readability
                $event->sheet->getDelegate()->getColumnDimension('A')->setWidth(25);
                $event->sheet->getDelegate()->getColumnDimension('B')->setWidth(35);
                $event->sheet->getDelegate()->getColumnDimension('C')->setWidth(25);
                $event->sheet->getDelegate()->getColumnDimension('D')->setWidth(35);
                $event->sheet->getDelegate()->getColumnDimension('E')->setWidth(20);
                $event->sheet->getDelegate()->getColumnDimension('F')->setWidth(20);
                $event->sheet->getDelegate()->getColumnDimension('G')->setWidth(20);
                $event->sheet->getDelegate()->getColumnDimension('H')->setWidth(15);
                $event->sheet->getDelegate()->getColumnDimension('I')->setWidth(25);
                $event->sheet->getDelegate()->getColumnDimension('J')->setWidth(40);
                $event->sheet->getDelegate()->getColumnDimension('K')->setWidth(15);
            }
        ];
    }
}
