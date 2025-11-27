<?php

namespace App\Exports;

use App\Models\ClassGroup;
use App\Models\Student;
use App\Models\StudyYear;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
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

    public function view(): view
    {
        // Handle multiple months
        $months = explode(',', $this->month);
        $isMultipleMonths = count($months) > 1;

        // Handle multiple class groups
        $classGroupIds = explode(',', $this->classGroupId);
        $decodedClassGroupIds = array_map(function ($id) {
            return Hashids::decode($id)[0];
        }, $classGroupIds);
        $isMultipleClasses = count($classGroupIds) > 1;

        $studyYear = StudyYear::find(Hashids::decode($this->yearId)[0]);
        $isMultiple = $isMultipleClasses || $isMultipleMonths;

        // If multiple, prepare grouped data
        $groupedData = [];
        if ($isMultiple) {
            foreach ($decodedClassGroupIds as $classGroupId) {
                foreach ($months as $month) {
                    $classGroup = ClassGroup::with('degree')->find($classGroupId);
                    $students = Student::whereHas('studentClass', function ($q) use ($classGroupId) {
                        $q->where('class_group_id', $classGroupId);
                        $q->where('study_year_id', Hashids::decode($this->yearId)[0]);
                    })->with(['attendance' => function ($q) use ($month) {
                        $q->where(\DB::raw('MONTH(date)'), $month);
                        $q->where('type', 'school');
                    }])->get();

                    // Only add to groupedData if students exist
                    if ($students->isNotEmpty()) {
                        $groupedData[] = [
                            'classGroup' => $classGroup,
                            'month' => $month,
                            'students' => $students
                        ];
                    }
                }
            }
        }

        $data = [
            'studyYear' => $studyYear,
            'classGroup' => $isMultiple ? null : ClassGroup::with('degree')->find($decodedClassGroupIds[0]),
            'month' => $months[0],
            'months' => $months,
            'students' => $isMultiple ? collect() : Student::whereHas('studentClass', function ($q) use ($decodedClassGroupIds) {
                $q->whereIn('class_group_id', $decodedClassGroupIds);
                $q->where('study_year_id', Hashids::decode($this->yearId)[0]);
            })->with(['attendance' => function ($q) use ($months) {
                $q->whereIn(\DB::raw('MONTH(date)'), $months);
                $q->where('type', 'school');
            }])->get(),
            'isMultiple' => $isMultiple,
            'groupedData' => $groupedData
        ];

        return view('school-present.print-excel', $data);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A5:Y5')->applyFromArray([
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
