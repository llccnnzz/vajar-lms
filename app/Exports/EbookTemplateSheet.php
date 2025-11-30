<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class EbookTemplateSheet implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithTitle
{
    public function collection()
    {
        return collect([]);
    }

    public function headings(): array
    {
        return [
            'ebook_category_id',
            'isbn',
            'title',
            'author',
            'publisher',
            'publication_year',
            'description'
        ];
    }

    public function map($row): array
    {
        return [];
    }

    public function title(): string
    {
        return 'Template E-Book';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Style header
                $event->sheet->getDelegate()->getStyle('A1:G1')
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFE2EFDA');
                
                $event->sheet->getDelegate()->getStyle('A1:G1')
                    ->getFont()
                    ->setBold(true);
                
                // Add example data with ebook_category_id
                $event->sheet->setCellValue('A2', '1');  // ebook_category_id (REQUIRED - lihat sheet Referensi Kategori)
                $event->sheet->setCellValue('B2', '978-0-123456-78-9');
                $event->sheet->setCellValue('C2', 'Laravel Programming Guide');  // title (REQUIRED)
                $event->sheet->setCellValue('D2', 'John Doe');
                $event->sheet->setCellValue('E2', 'Tech Publisher');
                $event->sheet->setCellValue('F2', '2024');
                $event->sheet->setCellValue('G2', 'Comprehensive guide to Laravel development');
                
                // Style example row
                $event->sheet->getDelegate()->getStyle('A2:G2')
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFF9F9F9');
                
                // Add separator and instructions (starting from row 10 to avoid import conflict)
                $event->sheet->setCellValue('A10', '══════════════════════════════════════════════════════════════');
                $event->sheet->setCellValue('A11', 'INSTRUKSI IMPORT:');
                $event->sheet->setCellValue('A12', '1. Gunakan ebook_category_id dari sheet "Referensi Kategori"');
                $event->sheet->setCellValue('A13', '2. ISBN bersifat opsional (boleh kosong)');
                $event->sheet->setCellValue('A14', '3. Title dan ebook_category_id WAJIB diisi');
                $event->sheet->setCellValue('A15', '4. File e-book harus diupload manual setelah import');
                $event->sheet->setCellValue('A16', '5. Hapus baris ini sebelum import, atau biarkan (otomatis di-skip)');
                $event->sheet->setCellValue('A17', '6. Data dimulai dari baris 2. Anda bisa tambah data di baris 3, 4, dst.');
                
                // Style instructions
                $event->sheet->getDelegate()->getStyle('A10:A17')
                    ->getFont()
                    ->setItalic(true)
                    ->getColor()
                    ->setARGB('FF666666');
            },
        ];
    }
}
