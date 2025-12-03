<?php

namespace App\Exports\Classroom;

use App\Models\Student;
use App\Models\StudyYear;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Vinkla\Hashids\Facades\Hashids;

class ClassAttendanceExport implements WithMultipleSheets
{
    private $yearId;
    private $numberOfMeeting;
    private $filter;
    private $classGroup;

    public function __construct($yearId, $numberOfMeeting, $filter = null)
    {
        $this->yearId = $yearId;
        $this->classGroup = getClassroomInfo();
        $this->numberOfMeeting = $numberOfMeeting;
        $this->filter = $filter;
    }

    public function sheets(): array
    {
        $studyYear = StudyYear::find(Hashids::decode($this->yearId)[0]);
        $meetings = explode(',', $this->numberOfMeeting);
        $sheets = [];

        foreach ($meetings as $meeting) {
            $students = Student::whereHas('studentClass', function ($q) {
                $q->where(['class_group_id' => $this->classGroup->class_group_id, 'study_year_id' => Hashids::decode($this->yearId)[0]]);
            })->with(['attendance' => function ($q) use ($meeting) {
                $q->whereNumberOfMeetings($meeting);
                $q->whereType('course');
            }])->where(function ($q) {
                $q->where('name', 'like', '%'.($this->filter != null ? $this->filter : '').'%')
                    ->orWhere('identity_number', 'like', '%'.($this->filter != null ? $this->filter : '').'%');
            })->get();

            // Only add sheet if students exist
            if ($students->isNotEmpty()) {
                $sheetTitle = 'Pertemuan ' . $meeting;
                $sheets[] = new ClassAttendanceSheetExport($studyYear, $this->classGroup, $meeting, $students, $sheetTitle);
            }
        }

        return $sheets;
    }
}
