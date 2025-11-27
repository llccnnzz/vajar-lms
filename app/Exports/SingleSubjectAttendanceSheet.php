<?php

namespace App\Exports;

use App\Models\Course;
use App\Models\Student;
use App\Models\StudyYear;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use Vinkla\Hashids\Facades\Hashids;

class SingleSubjectAttendanceSheet implements FromView, ShouldAutoSize, WithEvents, WithTitle
{
    protected $course;
    protected $classGroup;
    protected $year;
    protected $semester;
    protected $sheetName;

    public function __construct($course, $classGroup, $year, $semester, $sheetName)
    {
        $this->course = $course;
        $this->classGroup = $classGroup;
        $this->year = $year;
        $this->semester = $semester;
        $this->sheetName = $sheetName;
    }

    public function view(): View
    {
        $data = [
            'studyYear' => StudyYear::find(Hashids::decode($this->year)[0]),
            'course' => $this->course,
            'students' => Student::whereHas('studentClass', function ($q) {
                $q->where(['class_group_id' => hashId($this->classGroup, 'decode')[0], 'study_year_id' => Hashids::decode($this->year)[0]]);
            })->with(['attendance' => function ($q) {
                $q->whereCourseId($this->course->id);
                $q->whereType('course');
            }])->get()
        ];

        return view('class_attendance.print-excel', $data);
    }

    public function title(): string
    {
        return $this->sheetName;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Calculate last column based on number of meetings
                // Column A = No, Column B = Nama, Column C onwards = Pertemuan
                $lastColumnIndex = 2 + $this->course->number_of_meetings; // B (2) + meetings
                $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($lastColumnIndex);
                
                // Style for header row (Pertemuan) - row 6
                $event->sheet->getStyle("A6:{$lastColumn}6")->applyFromArray([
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
                
                // Style for date row (tanggal di bawah header pertemuan) - row 7
                $event->sheet->getStyle("C7:{$lastColumn}7")->applyFromArray([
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
