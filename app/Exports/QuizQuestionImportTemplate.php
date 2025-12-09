<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QuizQuestionImportTemplate implements FromArray, WithHeadings, WithStyles, WithColumnWidths
{
    public function array(): array
    {
        return [
            [
                'Pilihan Ganda',
                'Apa ibu kota Indonesia?',
                'Jakarta',
                'Bandung',
                'Surabaya',
                'Medan',
                'A',
                '10',
                '1'
            ],
            [
                'Pilihan Ganda',
                'Bahasa pemrograman apa yang digunakan untuk web development?',
                'PHP',
                'Java',
                'Python',
                'C++',
                'A',
                '10',
                '1'
            ],
            [
                'Pilihan Ganda Asosisasi',
                'Apa nama provinsi Indonesia?',
                'Jawa Timur',
                'Jawa Tengah',
                'Indonesia',
                'Surabaya',
                'A,B',
                '10',
                '1'
            ],
            [
                'Esai',
                'Jelaskan konsep pemrograman berorientasi objek.',
                '',
                '',
                '',
                '',
                '',
                '20',
                '1'
            ]
        ];
    }

    public function headings(): array
    {
        return [
            'Tipe Pertanyaan',
            'Teks Pertanyaan',
            'Opsi A',
            'Opsi B',
            'Opsi C',
            'Opsi D',
            'Jawaban Benar',
            'Poin',
            'Status Aktif'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Header row styling
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ]
            ],
            // Data rows styling
            'A2:I4' => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 15, // Question Type
            'B' => 50, // Question Text
            'C' => 20, // Option A
            'D' => 20, // Option B
            'E' => 20, // Option C
            'F' => 20, // Option D
            'G' => 15, // Correct Answer
            'H' => 10, // Points
            'I' => 10, // Is Active
        ];
    }
}
