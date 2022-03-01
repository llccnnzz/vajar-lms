<?php

namespace App\Http\Controllers\Classroom\ClassAttendance;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\StudyYear;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ClassAttendanceController extends Controller
{
    public function index()
    {
        $classRoom = getClassroomInfo();
        $data = [
            'title' => 'Absensi Kelas',
            'mods' => 'class_attendance',
            'studyYears' => StudyYear::get(),
            // 'endMonth' => Carbon::now()->endOfMonth(),
            // 'startMonth' => Carbon::now()->startOfMonth()
            'daysInMonth' => Carbon::now()->daysInMonth,
            'students' => Student::whereHas('studentClass', function ($q) use ($classRoom) {
                $q->where(['class_group_id' => $classRoom->class_group_id, 'study_year_id' => getStudyYear()->id]);
            })->orderBy('name', 'ASC')->get()
        ];

        return view($this->defaultLayout('classroom.class_attendance.index'), $data);
    }
}
