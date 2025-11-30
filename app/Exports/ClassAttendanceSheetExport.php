<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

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
                // Calculate dynamic column range based on number of meetings
                // Columns: A (No), B (Nama), then C onwards for each meeting
                $numberOfMeetings = $this->course->number_of_meetings ?? 0;
                $lastColumnIndex = 2 + $numberOfMeetings; // A=1, B=2, then meetings
                $lastColumn = $this->getColumnLetter($lastColumnIndex);
                
                // Style for header row (Pertemuan) - Row 6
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
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ]
                ]);

                // Style for date row (tanggal di bawah header pertemuan) - Row 7
                // Only apply to meeting columns (C onwards)
                if ($numberOfMeetings > 0) {
                    $event->sheet->getStyle('C7:' . $lastColumn . '7')->applyFromArray([
                        'font' => [
                            'size' => 10,
                            'bold' => false
                        ],
                        'alignment' => [
                            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        ],
                    ]);
                }
            }
        ];
    }
    
    /**
     * Convert column index to Excel column letter (A, B, C, ..., Z, AA, AB, ...)
     */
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
