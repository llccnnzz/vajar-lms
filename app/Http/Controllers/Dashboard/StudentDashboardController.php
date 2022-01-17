<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'courses' => $this->getCourse(),
        ];

        return view($this->defaultLayout('dashboard.index'), $data);
    }

    protected function getCourse()
    {
        $course = Course::where('class_group_id', \getStudentInfo()->studentClass[0]->class_group_id)
            ->where(['study_year_id' => \getStudyYear()->id, 'semester' => \getStudyYear()->semester, 'status' => 'open'])
            ->with(['teacher', 'subject', 'classGroup.studentClass', 'classGroup.major', 'classGroup.degree', 'studyYear', 'basicComptence'])
            ->orderBy('created_at', 'desc')
            ->get();
        return $course;
    }
}
