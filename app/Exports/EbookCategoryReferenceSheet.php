<?php

namespace App\Exports;

use App\Models\EbookCategory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class EbookCategoryReferenceSheet implements FromCollection, ShouldAutoSize, WithEvents, WithMapping, WithHeadings, WithTitle
{
    public function collection()
    {
        return EbookCategory::select('id', 'name')->orderBy('name')->get();
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->name
        ];
    }

    public function headings(): array
    {
        return ['ID', 'Nama Kategori'];
    }

    public function title(): string
    {
        return 'Referensi Kategori';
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
                    ->setARGB('FFDAE8FC');
                
                $event->sheet->getDelegate()->getStyle('A1:B1')
                    ->getFont()
                    ->setBold(true);
                
                // Add note
                $event->sheet->setCellValue('D1', 'Gunakan ID dari kolom ini untuk ebook_category_id');
                $event->sheet->getDelegate()->getStyle('D1')
                    ->getFont()
                    ->setItalic(true)
                    ->getColor()
                    ->setARGB('FF0066CC');
            },
        ];
    }
}
