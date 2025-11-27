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
                
                // Add example data
                $event->sheet->setCellValue('A2', '1');
                $event->sheet->setCellValue('B2', '978-0-123456-78-9');
                $event->sheet->setCellValue('C2', 'Laravel Programming Guide');
                $event->sheet->setCellValue('D2', 'John Doe');
                $event->sheet->setCellValue('E2', 'Tech Publisher');
                $event->sheet->setCellValue('F2', '2024');
                $event->sheet->setCellValue('G2', 'Comprehensive guide to Laravel development');
                
                // Add instructions
                $event->sheet->setCellValue('A4', 'Instruksi:');
                $event->sheet->setCellValue('A5', '1. Gunakan ebook_category_id dari sheet "Referensi Kategori"');
                $event->sheet->setCellValue('A6', '2. ISBN bersifat opsional');
                $event->sheet->setCellValue('A7', '3. File e-book harus diupload manual setelah import');
                
                $event->sheet->getDelegate()->getStyle('A4:A7')
                    ->getFont()
                    ->setItalic(true)
                    ->getColor()
                    ->setARGB('FF666666');
            },
        ];
    }
}
