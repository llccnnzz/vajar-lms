<?php

namespace App\Exports;

use App\Models\Course;
use App\Models\Student;
use App\Models\StudyYear;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Vinkla\Hashids\Facades\Hashids;

class AdminClassAttendanceExport implements FromView, ShouldAutoSize, WithEvents
{
    private $classGroup;
    private $course;
    private $year;
    private $semester;

    public function __construct($classGroup, $course, $year, $semester)
    {
        $this->classGroup = $classGroup;
        $this->course = $course;
        $this->year = $year;
        $this->semester = $semester;
    }

    public function view(): View
    {
        $classGroupIds = explode(',', $this->classGroup);
        $decodedClassGroupIds = array_map(function ($id) {
            $decoded = hashId($id, 'decode');
            return ! empty($decoded) ? $decoded[0] : null;
        }, $classGroupIds);
        $decodedClassGroupIds = array_filter($decodedClassGroupIds);

        // Handle nested comma-separated course IDs
        $courseIds = [];
        foreach (explode(',', $this->course) as $courseId) {
            if (strpos($courseId, ',') !== false) {
                $courseIds = array_merge($courseIds, explode(',', $courseId));
            } else {
                $courseIds[] = $courseId;
            }
        }

        $decodedCourseIds = array_map(function ($id) {
            $decoded = hashId($id, 'decode');
            return ! empty($decoded) ? $decoded[0] : null;
        }, $courseIds);
        $decodedCourseIds = array_filter($decodedCourseIds);

        $decodedYear = Hashids::decode($this->year);
        $studyYear = ! empty($decodedYear) ? StudyYear::find($decodedYear[0]) : null;
        $isMultiple = count($classGroupIds) > 1 || count($courseIds) > 1;

        // If multiple, prepare grouped data by course
        $groupedData = [];
        if ($isMultiple) {
            $courses = Course::whereIn('class_group_id', $decodedClassGroupIds)
                ->where('study_year_id', hashId($this->year, 'decode')[0])
                ->where('semester', $this->semester)
                ->whereIn('id', $decodedCourseIds)
                ->with('subject', 'classGroup.degree')
                ->get();

            foreach ($courses as $courseItem) {
                $students = Student::whereHas('studentClass', function ($q) use ($courseItem) {
                    $q->where('class_group_id', $courseItem->class_group_id);
                    $q->where('study_year_id', Hashids::decode($this->year)[0]);
                })->with(['attendance' => function ($q) use ($courseItem) {
                    $q->where('course_id', $courseItem->id);
                    $q->whereType('course');
                }])->get();

                // Only add to groupedData if students exist
                if ($students->isNotEmpty()) {
                    $groupedData[] = [
                        'course' => $courseItem,
                        'students' => $students
                    ];
                }
            }
        }

        $data = [
            'studyYear' => $studyYear,
            'course' => $isMultiple ? null : Course::whereIn('class_group_id', $decodedClassGroupIds)
                ->where('study_year_id', hashId($this->year, 'decode')[0])
                ->where('semester', $this->semester)
                ->whereIn('id', $decodedCourseIds)
                ->with('subject', 'classGroup.degree')
                ->first(),
            'students' => $isMultiple ? collect() : Student::whereHas('studentClass', function ($q) use ($decodedClassGroupIds) {
                $q->whereIn('class_group_id', $decodedClassGroupIds);
                $q->where('study_year_id', Hashids::decode($this->year)[0]);
            })->with(['attendance' => function ($q) use ($decodedCourseIds) {
                $q->whereIn('course_id', $decodedCourseIds);
                $q->whereType('course');
            }])->get(),
            'isMultiple' => $isMultiple,
            'groupedData' => $groupedData
        ];

        return view('class_attendance.print-excel', $data);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Style for header row (Pertemuan)
                $event->sheet->getStyle('A6:Z6')->applyFromArray([
                    'font' => [
                        'bold' => true
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_GRADIENT_LINEAR,
                        'rotation' => 90,
                        'startColor' => [
                            'argb' => 'FFA0A0A0',
                        ],
                        'endColor' => [
                            'argb' => 'FFFFFFFF',
                        ],
                    ],
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ]
                ]);

                // Style for date row (tanggal di bawah header pertemuan)
                $event->sheet->getStyle('C7:Z7')->applyFromArray([
                    'font' => [
                        'size' => 10,
                        'bold' => false
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    ],
                ]);
            }
        ];
    }
}
