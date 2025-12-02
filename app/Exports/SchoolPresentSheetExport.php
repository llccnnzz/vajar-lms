<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SchoolPresentSheetExport implements FromView, ShouldAutoSize, WithTitle, WithEvents
{
    private $studyYear;
    private $classGroup;
    private $month;
    private $students;
    private $sheetTitle;

    public function __construct($studyYear, $classGroup, $month, $students, $sheetTitle)
    {
        $this->studyYear = $studyYear;
        $this->classGroup = $classGroup;
        $this->month = $month;
        $this->students = $students;
        $this->sheetTitle = $sheetTitle;
    }

    public function view(): View
    {
        return view('school-present.print-excel', [
            'studyYear' => $this->studyYear,
            'classGroup' => $this->classGroup,
            'month' => $this->month,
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
                // Calculate the number of days in the month
                $year = $this->studyYear->year;
                $month = $this->month;
                $daysInMonth = date('t', strtotime($year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-01'));
                $lastColumn = $this->getColumnLetter(2 + $daysInMonth);
                
                $event->sheet->getStyle('A5:' . $lastColumn . '5')->applyFromArray([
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
