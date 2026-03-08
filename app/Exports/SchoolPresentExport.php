<?php

namespace App\Exports;

use App\Models\ClassGroup;
use App\Models\Student;
use App\Models\StudyYear;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Vinkla\Hashids\Facades\Hashids;

class SchoolPresentExport implements WithMultipleSheets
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

    public function sheets(): array
    {
        $sheets = [];
        
        // Handle multiple months
        $months = explode(',', $this->month);
        $isMultipleMonths = count($months) > 1;

        // Handle multiple class groups
        $classGroupIds = explode(',', $this->classGroupId);
        $decodedClassGroupIds = array_map(function ($id) {
            $decoded = Hashids::decode($id);
            return !empty($decoded) ? $decoded[0] : null;
        }, $classGroupIds);
        $decodedClassGroupIds = array_filter($decodedClassGroupIds);
        $isMultipleClasses = count($classGroupIds) > 1;

        $studyYear = StudyYear::find(Hashids::decode($this->yearId)[0]);
        $isMultiple = $isMultipleClasses || $isMultipleMonths;

        $monthArray = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        // If multiple, create separate sheets
        if ($isMultiple) {
            foreach ($decodedClassGroupIds as $classGroupId) {
                foreach ($months as $month) {
                    $classGroup = ClassGroup::with('degree')->find($classGroupId);
                    $students = Student::whereHas('studentClass', function ($q) use ($classGroupId) {
                        $q->where('class_group_id', $classGroupId);
                        $q->where('study_year_id', Hashids::decode($this->yearId)[0]);
                    })->with(['attendance' => function ($q) use ($month) {
                        $q->where(DB::raw('EXTRACT(MONTH FROM date)'), $month);
                        $q->where('type', 'school');
                    }])->get();

                    // Only add sheet if students exist
                    if ($students->isNotEmpty() && $classGroup) {
                        $sheetTitle = $classGroup->degree->degree . '-' . $classGroup->name . ' - ' . $monthArray[(int)$month];
                        // Excel sheet names must be 31 characters or less
                        if (strlen($sheetTitle) > 31) {
                            $sheetTitle = substr($sheetTitle, 0, 31);
                        }
                        
                        $sheets[] = new SchoolPresentSheetExport(
                            $studyYear,
                            $classGroup,
                            $month,
                            $students,
                            $sheetTitle
                        );
                    }
                }
            }
        } else {
            // Single sheet for non-multiple selection
            $classGroup = ClassGroup::with('degree')->find($decodedClassGroupIds[0]);
            $students = Student::whereHas('studentClass', function ($q) use ($decodedClassGroupIds) {
                $q->whereIn('class_group_id', $decodedClassGroupIds);
                $q->where('study_year_id', Hashids::decode($this->yearId)[0]);
            })->with(['attendance' => function ($q) use ($months) {
                $q->whereIn(DB::raw('EXTRACT(MONTH FROM date)'), $months);
                $q->where('type', 'school');
            }])->get();

            if ($students->isNotEmpty() && $classGroup) {
                $sheetTitle = '(' . $classGroup->degree->degree . ') ' . $classGroup->name . ' - ' . $monthArray[(int)$months[0]];
                if (strlen($sheetTitle) > 31) {
                    $sheetTitle = substr($sheetTitle, 0, 31);
                }
                
                $sheets[] = new SchoolPresentSheetExport(
                    $studyYear,
                    $classGroup,
                    $months[0],
                    $students,
                    $sheetTitle
                );
            }
        }

        return $sheets;
    }

}
