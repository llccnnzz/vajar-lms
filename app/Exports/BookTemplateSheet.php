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

class BookTemplateSheet implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithTitle
{
    public function collection()
    {
        return new Collection([
            ['', '', '', '', '', '', '', '']
        ]);
    }

    public function map($row): array
    {
        return ['', '', '', '', '', '', '', ''];
    }

    public function headings(): array
    {
        return [
            'ID Kategori',
            'ISBN',
            'Judul',
            'Penulis',
            'Penerbit',
            'Tahun Terbit',
            'Deskripsi',
            'Stok',
        ];
    }

    public function title(): string
    {
        return 'Buku';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A1:H1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                ]);
            },
        ];
    }
}


