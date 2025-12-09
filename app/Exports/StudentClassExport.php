<?php

namespace App\Exports;

use App\Models\ClassGroup;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentClassExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $studyYearId;

    public function __construct($studyYearId = null)
    {
        $this->studyYearId = $studyYearId ?? getStudyYear()->id;
    }

    public function collection()
    {
        return ClassGroup::with(['degree', 'major', 'studentClass' => function($query) {
            $query->where('study_year_id', $this->studyYearId);
        }])->orderBy('created_at', 'DESC')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Angkatan',
            'Jurusan',
            'Kelas',
            'Jumlah Siswa',
        ];
    }

    public function map($classGroup): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $classGroup->degree->degree ?? '-',
            $classGroup->major->name ?? '-',
            $classGroup->name,
            $classGroup->studentClass->where('study_year_id', $this->studyYearId)->count(),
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
            'B' => 12,
            'C' => 25,
            'D' => 25,
            'E' => 15,
        ];
    }
}

