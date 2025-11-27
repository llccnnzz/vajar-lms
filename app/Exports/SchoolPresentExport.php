<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use App\Models\ClassGroup;
use App\Models\Student;
use App\Models\StudyYear;
use Vinkla\Hashids\Facades\Hashids;

class SchoolPresentExport implements FromView, ShouldAutoSize, WithEvents
{
    
    private $yearId;
    private $classGroupId;
    private $month;

    public function __construct($yearId, $month, $classGroupId)
    {
        $this->yearId = $yearId;
        $this->classGroupId = $classGroupId;
        $this->month = $month;
    }

    public function view() : view 
    {
        $studyYear = StudyYear::find(Hashids::decode($this->yearId)[0]);
        
        $data = [
            'studyYear' => $studyYear,
            'classGroup' => ClassGroup::find(Hashids::decode($this->classGroupId)[0]),
            'month' => $this->month,
            'students' => Student::whereHas('studentClass', function($q) {
                $q->where(['class_group_id' => Hashids::decode($this->classGroupId)[0], 'study_year_id' => Hashids::decode($this->yearId)[0]]);
            })->with(['attendance' => function($q) {
                $q->whereMonth('date', $this->month);
            }])->get()
        ];
        
        // Calculate and store days in month for registerEvents
        $this->daysInMonth = date('t', strtotime($studyYear->year .'-'. str_pad($this->month, 2, 0, STR_PAD_LEFT) .'-01'));

        return view('school-present.print-excel', $data);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Calculate last column based on days in month
                $lastColumnIndex = 2 + ($this->daysInMonth ?? 31); // Default 31 if not set
                $lastColumn = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($lastColumnIndex);
                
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
