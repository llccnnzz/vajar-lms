<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Course;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TeacherDashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard',
            'courses' => $this->getCourse(),
            'mods' => 'teacher_dashboard',
            'announcements' => $this->getAnnouncements(),
        ];

        return view($this->defaultLayout('dashboard.index'), $data);
    }

    protected function getAnnouncements()
    {
        $announcement = Announcement::where('recipient', 'all')
            ->orWhere('recipient', 'teachers')
            ->where('status', true)
            ->orderBy('created_at', 'DESC')
            ->get()->filter(function ($item) {
                if (Carbon::now()->between($item->start_time, $item->end_time)) {
                    return $item;
                }
            });
        return $announcement;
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

    public function profile()
    {
        $data = [
            'title' => 'Profile',
            'mods' => 'teacher_dashboard',
        ];

        return view($this->defaultLayout('teacher.profile'), $data);
    }

    public function updateProfile(Request $request)
    {
        $data = [
            'title' => 'Update Profile',
            'mods' => 'teacher_dashboard',
        ];

        return view($this->defaultLayout('teacher.profile'), $data);
    }
}
