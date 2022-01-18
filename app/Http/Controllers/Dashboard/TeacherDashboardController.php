<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'courses' => $this->getCourse(),
            'mods' => 'teacher_dashboard'
        ];

        return view($this->defaultLayout('dashboard.index'), $data);
    }

    protected function getCourse()
    {
        $course = Course::where('teacher_id', getInfoLogin()->userable->id)
            ->where(['study_year_id' => \getStudyYear()->id, 'semester' => \getStudyYear()->semester])
            ->with(['teacher', 'subject', 'classGroup.studentClass', 'classGroup.major', 'classGroup.degree', 'studyYear', 'basicComptence'])
            ->orderBy('created_at', 'desc')
            ->get();
        return $course;
    }

    public function openClass(Course $course)
    {
        try {
            $course->update([
                'status' => 'open'
            ]);
            return \response()->json([
                'status' => 'success',
                'message' => 'Kelas berhasil dibuka'
            ], 200);
        } catch (\Exception $e) {
            return \response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }
}
