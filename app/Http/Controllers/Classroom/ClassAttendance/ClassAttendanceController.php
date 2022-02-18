<?php

namespace App\Http\Controllers\Classroom\ClassAttendance;

use App\Http\Controllers\Controller;
use App\Models\StudyYear;
use Illuminate\Http\Request;

class ClassAttendanceController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Absensi Kelas',
            'mods' => 'class_attendance',
            'studyYears' => StudyYear::get()
        ];

        return view($this->defaultLayout('classroom.class_attendance.index'), $data);
    }
}
