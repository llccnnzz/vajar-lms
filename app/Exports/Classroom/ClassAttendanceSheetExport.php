<?php

namespace App\Exports\Classroom;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ClassAttendanceSheetExport implements FromView, ShouldAutoSize, WithTitle, WithEvents
{
    private $studyYear;
    private $classGroup;
    private $meeting;
    private $students;
    private $sheetTitle;

    public function __construct($studyYear, $classGroup, $meeting, $students, $sheetTitle)
    {
        $this->studyYear = $studyYear;
        $this->classGroup = $classGroup;
        $this->meeting = $meeting;
        $this->students = $students;
        $this->sheetTitle = $sheetTitle;
    }

    public function view(): View
    {
        return view('classroom.class_attendance.print-excel', [
            'classGroup' => $this->classGroup,
            'course' => $this->classGroup,
            'studyYear' => $this->studyYear,
            'numberOfMeeting' => $this->meeting,
            'meetings' => [$this->meeting],
            'isMultiple' => false,
            'groupedData' => [[
                'meeting' => $this->meeting,
                'students' => $this->students
            ]]
        ]);
    }

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A5:E5')->applyFromArray([
                    'font' => [
                        'bold' => true
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_GRADIENT_LINEAR,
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
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ]
                ]);
            }
        ];
    }
}
