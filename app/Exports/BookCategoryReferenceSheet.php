<?php

namespace App\Exports;

use App\Models\BookCategory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class BookCategoryReferenceSheet implements FromCollection, ShouldAutoSize, WithEvents, WithMapping, WithHeadings, WithTitle
{
    public function collection()
    {
        return BookCategory::select('id', 'name')->orderBy('name')->get();
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->name,
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Kategori',
        ];
    }

    public function title(): string
    {
        return 'Kategori';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A1:B1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                ]);
            },
        ];
    }
}


