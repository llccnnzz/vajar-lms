<?php

namespace App\Http\Controllers\StudentPresence;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class StudentPresenceController extends Controller
{
    public function index()
    {

        $data = [
            'title' => 'Presensi Siswa',
            'mods' => 'student_presence'
        ];

        return view($this->defaultLayout('dashboard.student.student_presence.index'), $data);
    }

    public function presence(Request $request)
    {

        $data = explode('|', $request->data);
        $studyYear = getStudyYear();

        Attendance::create([
            'type' => 'school',
            'course_id' => null,
            'student_id' => Auth::user()->userable->id,
            'study_year_id' => $studyYear->id,
            'semester' => $studyYear->semester,
            'checkin' => Carbon::now(),
        ]);
    }
}
