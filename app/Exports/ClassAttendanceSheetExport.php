<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ClassAttendanceSheetExport implements FromView, ShouldAutoSize, WithTitle, WithEvents
{
    private $studyYear;
    private $course;
    private $students;
    private $sheetTitle;

    public function __construct($studyYear, $course, $students, $sheetTitle)
    {
        $this->studyYear = $studyYear;
        $this->course = $course;
        $this->students = $students;
        $this->sheetTitle = $sheetTitle;
    }

    public function view(): View
    {
        return view('class_attendance.print-excel', [
            'studyYear' => $this->studyYear,
            'course' => $this->course,
            'students' => $this->students,
            'isMultiple' => false,
            'groupedData' => []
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
                $numberOfMeetings = $this->course->number_of_meetings ?? 0;
                $lastColumnIndex = 2 + $numberOfMeetings;
                $lastColumn = $this->getColumnLetter($lastColumnIndex);
                
                $event->sheet->getStyle('A6:' . $lastColumn . '6')->applyFromArray([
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
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ]
                ]);

                if ($numberOfMeetings > 0) {
                    $event->sheet->getStyle('C7:' . $lastColumn . '7')->applyFromArray([
                        'font' => [
                            'size' => 10,
                            'bold' => false
                        ],
                        'alignment' => [
                            'horizontal' => Alignment::HORIZONTAL_CENTER,
                        ],
                    ]);
                }
            }
        ];
    }
    
    private function getColumnLetter($columnIndex)
    {
        $letter = '';
        while ($columnIndex > 0) {
            $temp = ($columnIndex - 1) % 26;
            $letter = chr(65 + $temp) . $letter;
            $columnIndex = floor(($columnIndex - $temp) / 26);
        }
        return $letter;
    }
}
