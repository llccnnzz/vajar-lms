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

class StudentTemplateSheets implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithTitle
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return new Collection([
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            ''
        ]);
    }

    public function map($row): array
    {
        return [
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            ''
        ];
    }

    public function headings(): array
    {
        return [
            'Nomor Identitas',
            'Nama',
            'ID Jurusan',
            'Jenis Kelamin (L/P)',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Email',
            'Nomor Telepon',
            'Nomor Telepon Ortu',
            'Alamat'
        ];
    }

    public function title(): string
    {
        return 'Siswa';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Style header with green background
                $event->sheet->getDelegate()->getStyle('A1:J1')
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFE2EFDA');

                $event->sheet->getDelegate()->getStyle('A1:J1')
                    ->getFont()
                    ->setBold(true);

                // Add example data
                $event->sheet->setCellValue('A2', '2024001');  // nomor_identitas (REQUIRED)
                $event->sheet->setCellValue('B2', 'Ahmad Pratama');  // nama (REQUIRED)
                $event->sheet->setCellValue('C2', '1');  // id_jurusan (REQUIRED - lihat sheet Jurusan)
                $event->sheet->setCellValue('D2', 'L');  // jenis_kelamin_lp (REQUIRED: L atau P)
                $event->sheet->setCellValue('E2', 'Jakarta');  // tempat_lahir
                $event->sheet->setCellValue('F2', '2008-05-15');  // tanggal_lahir (format: YYYY-MM-DD)
                $event->sheet->setCellValue('G2', 'ahmad.pratama@student.com');  // email (REQUIRED & UNIQUE)
                $event->sheet->setCellValue('H2', '081234567890');  // nomor_telepon
                $event->sheet->setCellValue('I2', '081234567899');  // nomor_telepon_ortu
                $event->sheet->setCellValue('J2', 'Jl. Merdeka No. 1, Jakarta');  // alamat
    
                // Style example row with light gray background
                $event->sheet->getDelegate()->getStyle('A2:J2')
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFF9F9F9');

                // Add separator and detailed instructions (starting from row 10)
                $event->sheet->setCellValue('B10', '════════════════════════════════════════════════════════════════════════════════');
                $event->sheet->setCellValue('B11', 'INSTRUKSI IMPORT DATA SISWA:');
                $event->sheet->mergeCells('B11:K11');

                $event->sheet->setCellValue('B13', 'KOLOM WAJIB DIISI:');
                $event->sheet->setCellValue('B14', '  • Nomor Identitas = NIS/NISN siswa');
                $event->sheet->setCellValue('B15', '  • Nama = Nama lengkap siswa');
                $event->sheet->setCellValue('B16', '  • ID Jurusan = ID Jurusan (lihat sheet "Jurusan" untuk referensi)');
                $event->sheet->setCellValue('B17', '  • Jenis Kelamin (L/P) = Hanya "L" (Laki-laki) atau "P" (Perempuan)');
                $event->sheet->setCellValue('B18', '  • Email = Email valid dan UNIK (tidak boleh duplikat)');
                $event->sheet->setCellValue('B19', '  • Tempat Lahir = Tempat lahir siswa');
                $event->sheet->setCellValue('B20', '  • Tanggal Lahir = Format: YYYY-MM-DD atau DD/MM/YYYY (contoh: 2008-05-15)');
                $event->sheet->setCellValue('B21', '  • Nomor Telepon = Nomor HP siswa');
                $event->sheet->setCellValue('B22', '  • Nomor Telepon Ortu = Nomor HP orang tua/wali');
                $event->sheet->setCellValue('B23', '  • Alamat = Alamat lengkap siswa');

                $event->sheet->setCellValue('B25', 'CARA IMPORT:');
                $event->sheet->setCellValue('B26', '  1. Cek pada sheet "Jurusan" untuk mendapatkan ID Jurusan yang valid');
                $event->sheet->setCellValue('B27', '  2. Isi data siswa mulai dari baris 2 (atau baris 3, 4, dst)');
                $event->sheet->setCellValue('B28', '  3. Pastikan semua kolom WAJIB sudah terisi');
                $event->sheet->setCellValue('B29', '  4. Simpan file Excel ini');
                $event->sheet->setCellValue('B30', '  5. Buka halaman Data Siswa → Klik "Import Siswa"');
                $event->sheet->setCellValue('B31', '  6. Upload file Excel → Klik "Import"');
                $event->sheet->setCellValue('B32', '  7. Tunggu proses selesai dan cek notifikasi');

                $event->sheet->setCellValue('B34', 'CATATAN PENTING:');
                $event->sheet->setCellValue('B35', '  ✓ Jika Nomor Identitas SUDAH ADA → Data akan DIUPDATE');
                $event->sheet->setCellValue('B36', '  ✓ Jika Nomor Identitas BARU → Data akan DITAMBAHKAN');
                $event->sheet->setCellValue('B37', '  ✓ Username default = Nomor Identitas');
                $event->sheet->setCellValue('B38', '  ✓ Password default = Nomor Identitas (siswa harus ganti setelah login pertama)');
                $event->sheet->setCellValue('B39', '  ✓ Email harus UNIK (tidak boleh sama dengan siswa lain)');
                $event->sheet->setCellValue('B40', '  ✓ Format tanggal: YYYY-MM-DD (2008-05-15) atau DD/MM/YYYY (15/05/2008)');
                $event->sheet->setCellValue('B41', '  ✓ Nomor Telepon Ortu BOLEH SAMA untuk saudara kandung');
                $event->sheet->setCellValue('B42', '  ✓ Nomor Telepon Siswa BOLEH SAMA dengan Nomor Telepon Ortu');
                $event->sheet->setCellValue('B43', '  ✓ Hapus baris instruksi ini sebelum import, atau biarkan (otomatis di-skip)');

                // Style instructions with italic gray text
                $event->sheet->getDelegate()->getStyle('B10:K44')
                    ->getFont()
                    ->setItalic(true)
                    ->getColor()
                    ->setARGB('FF666666');

                // Bold for section headers
                foreach ([11, 13, 25, 34] as $row) {
                    $event->sheet->getDelegate()->getStyle('A' . $row)
                        ->getFont()
                        ->setBold(true)
                        ->setItalic(false)
                        ->getColor()
                        ->setARGB('FF000000');
                }

                // Set column widths for better readability
                $event->sheet->getDelegate()->getColumnDimension('A')->setWidth(10);
                $event->sheet->getDelegate()->getColumnDimension('B')->setWidth(30);
                $event->sheet->getDelegate()->getColumnDimension('C')->setWidth(15);
                $event->sheet->getDelegate()->getColumnDimension('D')->setWidth(20);
                $event->sheet->getDelegate()->getColumnDimension('E')->setWidth(20);
                $event->sheet->getDelegate()->getColumnDimension('F')->setWidth(20);
                $event->sheet->getDelegate()->getColumnDimension('G')->setWidth(35);
                $event->sheet->getDelegate()->getColumnDimension('H')->setWidth(20);
                $event->sheet->getDelegate()->getColumnDimension('I')->setWidth(25);
                $event->sheet->getDelegate()->getColumnDimension('J')->setWidth(40);
            }
        ];
    }
}
