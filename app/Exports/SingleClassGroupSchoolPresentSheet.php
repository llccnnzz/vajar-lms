<?php

namespace App\Exports;

use App\Models\ClassGroup;
use App\Models\Student;
use App\Models\StudyYear;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use Vinkla\Hashids\Facades\Hashids;

class SingleClassGroupSchoolPresentSheet implements FromView, ShouldAutoSize, WithEvents, WithTitle
{
    protected $classGroup;
    protected $year;
    protected $month;
    protected $sheetName;

    public function __construct($classGroup, $year, $month, $sheetName)
    {
        $this->classGroup = $classGroup;
        $this->year = $year;
        $this->month = $month;
        $this->sheetName = $sheetName;
    }

    /**
     * Return view for sheet content
     *
     * @return View
     */
    public function view(): View
    {
        $studyYear = StudyYear::find(Hashids::decode($this->year)[0]);
        
        $data = [
            'studyYear' => $studyYear,
            'classGroup' => $this->classGroup,
            'month' => $this->month,
            'students' => Student::whereHas('studentClass', function ($q) use ($studyYear) {
                $q->where([
                    'class_group_id' => $this->classGroup->id,
                    'study_year_id' => $studyYear->id
                ]);
            })->with(['attendance' => function ($q) {
                $q->whereMonth('date', $this->month);
            }])->get()
        ];

        return view('school-present.print-excel', $data);
    }

    /**
     * Sheet title (class group name)
     *
     * @return string
     */
    public function title(): string
    {
        return $this->sheetName;
    }

    /**
     * Register events for styling
     *
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Calculate days in month
                $studyYear = StudyYear::find(Hashids::decode($this->year)[0]);
                $daysInMonth = date('t', strtotime($studyYear->year .'-'. str_pad($this->month, 2, 0, STR_PAD_LEFT) .'-01'));
                
                // Calculate last column based on days in month
                // Column A = No, Column B = Nama, Column C onwards = Day 1-31
                $lastColumnIndex = 2 + $daysInMonth; // B (2) + days
                $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($lastColumnIndex);
                
                // Style for header row - row 5
                $event->sheet->getStyle("A5:{$lastColumn}5")->applyFromArray([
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
            }
        ];
    }
}
