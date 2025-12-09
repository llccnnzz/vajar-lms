<?php

namespace App\Exports;

use App\Models\Course;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CourseExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $studyYearId;
    protected $semester;
    protected $classGroupId;

    public function __construct($studyYearId = null, $semester = null, $classGroupId = null)
    {
        $this->studyYearId = $studyYearId;
        $this->semester = $semester;
        $this->classGroupId = $classGroupId;
    }

    public function collection()
    {
        $query = Course::with(['classGroup.degree', 'classGroup.major', 'teacher', 'subject', 'studyYear']);

        // Apply filters
        if ($this->studyYearId) {
            $query->where('study_year_id', $this->studyYearId);
        }
        if ($this->semester) {
            $query->where('semester', $this->semester);
        }
        if ($this->classGroupId) {
            $query->where('class_group_id', $this->classGroupId);
        }

        return $query->orderBy('created_at', 'DESC')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Course',
            'Guru Pengampu',
            'NIP',
            'Kelas',
            'Tahun Ajaran',
            'Semester',
            'Mata Pelajaran',
            'KKM',
            'Jumlah Pertemuan',
            'Status',
        ];
    }

    public function map($course): array
    {
        static $no = 0;
        $no++;

        // Generate course name
        $courseName = '';
        if ($course->classGroup && $course->classGroup->major && $course->classGroup->degree && $course->subject) {
            $courseName = $course->classGroup->major->short_name . ' ' .
                         $course->classGroup->degree->degree . ' ' .
                         $course->classGroup->name . '_' .
                         $course->subject->name;
        }

        // Generate class group name
        $classGroup = '';
        if ($course->classGroup && $course->classGroup->degree) {
            $classGroup = $course->classGroup->degree->degree . ' ' . $course->classGroup->name;
        }

        // Generate study year display
        $studyYear = '';
        if ($course->studyYear) {
            $studyYear = $course->studyYear->year . '/' . ($course->studyYear->year + 1);
        }

        return [
            $no,
            $courseName,
            $course->teacher->name ?? '-',
            $course->teacher->identity_number ?? '-',
            $classGroup,
            $studyYear,
            $course->semester == 1 ? 'Ganjil' : 'Genap',
            $course->subject->name ?? '-',
            $course->subject->grade ?? '-',
            $course->number_of_meetings ?? '-',
            $course->status == 'open' ? 'Aktif' : 'Tidak Aktif',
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
            'B' => 40,
            'C' => 30,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 10,
            'H' => 25,
            'I' => 8,
            'J' => 15,
            'K' => 12,
        ];
    }
}

