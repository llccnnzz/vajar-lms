<?php

namespace App\Exports;

use App\Models\Subject;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SubjectExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Subject::with(['major', 'degree'])->orderBy('created_at', 'DESC')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Angkatan',
            'Jurusan',
            'Kode',
            'Nama Mata Pelajaran',
            'KKM',
            'Status',
        ];
    }

    public function map($subject): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            isset($subject->degree) ? $subject->degree->degree : 'Semua Angkatan',
            isset($subject->major) ? $subject->major->name : 'Semua Jurusan',
            $subject->code,
            $subject->name,
            $subject->grade,
            $subject->status ? 'Aktif' : 'Tidak Aktif',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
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
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 15,
            'C' => 25,
            'D' => 12,
            'E' => 30,
            'F' => 8,
            'G' => 12,
        ];
    }
}

