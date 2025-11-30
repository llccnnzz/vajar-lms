<?php

namespace App\Exports;

use App\Models\Course;
use App\Models\Student;
use App\Models\StudyYear;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;
use Vinkla\Hashids\Facades\Hashids;

class AdminClassAttendanceExport implements WithMultipleSheets
{
    private $classGroup;
    private $course;
    private $year;
    private $semester;

    public function __construct($classGroup, $course, $year, $semester)
    {
        $this->classGroup = $classGroup;
        $this->course = $course;
        $this->year = $year;
        $this->semester = $semester;
    }

    public function sheets(): array
    {
        $classGroupIds = explode(',', $this->classGroup);
        $decodedClassGroupIds = array_map(function ($id) {
            $decoded = hashId($id, 'decode');
            return ! empty($decoded) ? $decoded[0] : null;
        }, $classGroupIds);
        $decodedClassGroupIds = array_filter($decodedClassGroupIds);

        // Handle nested comma-separated course IDs
        $courseIds = [];
        foreach (explode(',', $this->course) as $courseId) {
            if (strpos($courseId, ',') !== false) {
                $courseIds = array_merge($courseIds, explode(',', $courseId));
            } else {
                $courseIds[] = $courseId;
            }
        }

        $decodedCourseIds = array_map(function ($id) {
            $decoded = hashId($id, 'decode');
            return ! empty($decoded) ? $decoded[0] : null;
        }, $courseIds);
        $decodedCourseIds = array_filter($decodedCourseIds);

        $decodedYear = Hashids::decode($this->year);
        $studyYear = ! empty($decodedYear) ? StudyYear::find($decodedYear[0]) : null;

        $sheets = [];

        // Get courses with their class groups
        $courses = Course::whereIn('class_group_id', $decodedClassGroupIds)
            ->where('study_year_id', hashId($this->year, 'decode')[0])
            ->where('semester', $this->semester)
            ->whereIn('id', $decodedCourseIds)
            ->with('subject', 'classGroup.degree')
            ->get();

        foreach ($courses as $courseItem) {
            $students = Student::whereHas('studentClass', function ($q) use ($courseItem) {
                $q->where('class_group_id', $courseItem->class_group_id);
                $q->where('study_year_id', Hashids::decode($this->year)[0]);
            })->with(['attendance' => function ($q) use ($courseItem) {
                $q->where('course_id', $courseItem->id);
                $q->whereType('course');
            }])->get();

            // Only add sheet if students exist
            if ($students->isNotEmpty()) {
                $sheetTitle = '(' . $courseItem->classGroup->degree->degree . ') ' . $courseItem->classGroup->name . ' - ' . $courseItem->subject->name;
                
                // Excel sheet name limit is 31 characters
                if (strlen($sheetTitle) > 31) {
                    $sheetTitle = substr($sheetTitle, 0, 31);
                }

                $sheets[] = new ClassAttendanceSheetExport($studyYear, $courseItem, $students, $sheetTitle);
            }
        }

        return $sheets;
    }
}
