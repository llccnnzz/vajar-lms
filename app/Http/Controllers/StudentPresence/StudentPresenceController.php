<?php

namespace App\Http\Controllers\StudentPresence;

use App\Http\Controllers\Controller;
use App\Models\Shift;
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

<<<<<<< HEAD
        if ($data[0] == 'a') {

            $attendanceStatus = $this->getAttendancePresenceStatus();

            if (!$attendanceStatus) return response()->json([
                'message' => 'Anda belum bisa absen masuk sebelum jam yang telah ditentukan !'
            ], 400);

            Attendace::create([
                'type' => 'school',
                'course_id' => null,
                'student_id' => Auth::user()->userable->id,
                'study_year_id' => $studyYear->id,
                'semester' => $studyYear->semester,
                'checkin' => Carbon::now(),
                'date' => Carbon::now(),
                'status' => $attendanceStatus,
            ]);

            return response()->json([
                'message' => 'Absensi masuk berhasil ! Terimakasih :)'
            ]);
        } else {

            if ($this->isExitAttendanceOpened()) {
                $attendance = Attendace::whereDate('date', Carbon::today())->where('checkin', '!=', null);

                if ($attendance) {

                    $attendance->checkout = Carbon::now();

                    return response()->json([
                        'message' => 'Absensi pulang berhasil ! terimakasih :)'
                    ]);
                } else {
                    return response()->json([
                        'message' => 'Tidak dapat absen pulang, anda belum melakukan absensi masuk !'
                    ], 400);
                }
            } else {
                return response()->json([
                    'message' => 'Jam absen pulang masih ditutup !'
                ], 500);
            }
        }

    }

    private function getAttendancePresenceStatus()
    {
        $currentTime = strtotime(Carbon::now()->format('H:i:s'));
        $shift = Shift::where('status', true)->first();
        $startEntry = strtotime($shift->start_entry);
        $startTimeEntry = strtotime($shift->start_time_entry);
        $lastTimeEntry = strtotime($shift->last_time_entry);

        if ($currentTime < $startEntry) {
            return false;
        } else if ($currentTime <= $startTimeEntry) {
            return 'present';
        } else if ($currentTime <= $lastTimeEntry) {
            return 'late';
        } else if ($currentTime > $lastTimeEntry) {
            return 'absent';
        }
    }

    private function isExitAttendanceOpened()
    {

        $shift = Shift::where('status', true)->first();

        $startExit = strtotime($shift->start_exit);

        return (strtotime(Carbon::now()->format('H:i:s')) > $startExit);
=======
        Attendance::create([
            'type' => 'school',
            'course_id' => null,
            'student_id' => Auth::user()->userable->id,
            'study_year_id' => $studyYear->id,
            'semester' => $studyYear->semester,
            'checkin' => Carbon::now(),
        ]);
>>>>>>> 05f67a5eeef9ce6b5002b954501fae4034c69762
    }
}
