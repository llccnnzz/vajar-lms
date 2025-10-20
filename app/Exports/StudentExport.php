<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Student::with(['major', 'studentClass.classGroup.degree'])
            ->orderBy('created_at', 'DESC')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama',
            'Jurusan',
            'Kelas Saat Ini',
            'Jenis Kelamin',
            'Email',
            'No. Telepon',
            'No. Telepon Orang Tua',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Alamat',
            'Status',
        ];
    }

    public function map($student): array
    {
        static $no = 0;
        $no++;

        // Get current class (filter by active study year)
        $currentClass = '-';
        if ($student->studentClass->isNotEmpty()) {
            $activeStudentClass = $student->studentClass->where('study_year_id', getStudyYear()->id)->first();
            if ($activeStudentClass && $activeStudentClass->classGroup) {
                $classGroup = $activeStudentClass->classGroup;
                if ($classGroup->degree) {
                    $currentClass = $classGroup->degree->degree . ' ' . $classGroup->name;
                }
            }
        }

        return [
            $no,
            $student->identity_number,
            $student->name,
            $student->major->name ?? '-',
            $currentClass,
            $student->gender === 'male' ? 'Laki-Laki' : ($student->gender === 'female' ? 'Perempuan' : 'Lainnya'),
            $student->email,
            $student->phone_number,
            $student->parent_phone_number,
            $student->birthplace ?? '-',
            $student->birthdate ? \Carbon\Carbon::parse($student->birthdate)->format('d/m/Y') : '-',
            $student->address,
            $student->status ? 'Aktif' : 'Tidak Aktif',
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
            'C' => 30,
            'D' => 20,
            'E' => 15,
            'F' => 15,
            'G' => 25,
            'H' => 15,
            'I' => 15,
            'J' => 20,
            'K' => 15,
            'L' => 30,
            'M' => 12,
        ];
    }
}

