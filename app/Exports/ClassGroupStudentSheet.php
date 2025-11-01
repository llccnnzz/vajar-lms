<?php

namespace App\Exports;

use App\Models\ClassGroup;
use App\Models\StudentClass;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClassGroupStudentSheet implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected $classGroup;

    public function __construct(ClassGroup $classGroup)
    {
        $this->classGroup = $classGroup;
    }

    public function collection()
    {
        $studyYear = getStudyYear();
        
        if (!$studyYear) {
            return collect([]);
        }

        $studentClasses = StudentClass::where('class_group_id', $this->classGroup->id)
            ->where('study_year_id', $studyYear->id)
            ->with(['student.major'])
            ->orderBy('created_at', 'ASC')
            ->get();

        return $studentClasses->map(function ($studentClass) {
            return $studentClass->student;
        })->filter(); // Filter out null values
    }

    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama',
            'Jurusan',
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

        return [
            $no,
            $student->identity_number ?? '-',
            $student->name ?? '-',
            $student->major->name ?? '-',
            $student->gender === 'male' ? 'Laki-Laki' : ($student->gender === 'female' ? 'Perempuan' : 'Lainnya'),
            $student->email ?? '-',
            $student->phone_number ?? '-',
            $student->parent_phone_number ?? '-',
            $student->birthplace ?? '-',
            $student->birthdate ? \Carbon\Carbon::parse($student->birthdate)->format('d/m/Y') : '-',
            $student->address ?? '-',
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
            'F' => 25,
            'G' => 15,
            'H' => 15,
            'I' => 20,
            'J' => 15,
            'K' => 30,
            'L' => 12,
        ];
    }

    public function title(): string
    {
        // Format: degree.degree-classGroup.name
        $degree = $this->classGroup->degree->degree ?? '';
        $className = $this->classGroup->name;
        $sheetName = $degree . '-' . $className;
        
        // Excel sheet name max 31 characters
        if (strlen($sheetName) > 31) {
            $sheetName = substr($sheetName, 0, 31);
        }
        
        return $sheetName;
    }
}

