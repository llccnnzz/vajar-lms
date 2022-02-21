<?php

namespace App\Http\Controllers\Course;

use App\Http\Controllers\Controller;
use App\Models\BasicCompetence;
use App\Models\CoreCompetence;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseDetailController extends Controller
{
    public function index(Course $course)
    {
        $coursename = $course->classGroup->major->short_name . ' ' . $course->classGroup->degree->degree . ' ' . $course->classGroup->name . '_' . $course->subject->name;
        $data = [
            'title' => $coursename,
            'mods' => 'course_detail',
            'course' => $course,
            'basicComptence' => BasicCompetence::where('course_id', $course->id)->with('coreCompetence')->get(),
            'coreCompetence' => CoreCompetence::all()
        ];

        return view($this->defaultLayout('course.detail.index'), $data);
    }
}
