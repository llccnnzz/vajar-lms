<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class EbookCategoryImportTemplate implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithTitle
{
    public function collection()
    {
        return collect([]);
    }

    public function headings(): array
    {
        return ['name', 'description'];
    }

    public function map($row): array
    {
        return [];
    }

    public function title(): string
    {
        return 'Template Kategori E-Book';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // Style header
                $event->sheet->getDelegate()->getStyle('A1:B1')
                    ->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFE2EFDA');
                
                $event->sheet->getDelegate()->getStyle('A1:B1')
                    ->getFont()
                    ->setBold(true);
                
                // Add example data
                $event->sheet->setCellValue('A2', 'Programming');
                $event->sheet->setCellValue('B2', 'E-Books about programming and software development');
                
                $event->sheet->setCellValue('A3', 'Science');
                $event->sheet->setCellValue('B3', 'Scientific e-books and research materials');
            },
        ];
    }
}
