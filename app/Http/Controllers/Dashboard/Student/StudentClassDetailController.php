<?php

namespace App\Http\Controllers\Dashboard\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class StudentClassDetailController extends Controller
{
    public function index(Course $course)
    {
        $data = [
            'title' => 'Detail Kelas',
            'mods' => '',
            'course' => $course
        ];

        return view($this->defaultLayout('dashboard.student.class_detail.index'), $data);
    }
}
