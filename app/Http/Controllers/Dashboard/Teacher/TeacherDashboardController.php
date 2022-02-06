<?php

namespace App\Http\Controllers\Dashboard\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeacherRequest;
use App\Models\Announcement;
use App\Models\Course;
use Carbon\Carbon;
use Illuminate\Http\Request;
use File;
use Illuminate\Support\Facades\Storage;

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

        return view($this->defaultLayout('dashboard.teacher.profile'), $data);
    }

    public function updateProfile(Request $request)
    {
        $data = [
            'title' => 'Update Profile',
            'mods' => 'teacher_dashboard',
            'action' => route('teachers.profile.update-profile'),
        ];

        return view($this->defaultLayout('dashboard.teacher.update_profile'), $data);
    }
    public function updateTeacherProfile(TeacherRequest $request)
    {
        try {
            $teacher = getInfoLogin()->userable;

            if ($request->hasFile('picture')) {
                $pathUser = public_path('assets/images/users');
                if (file_exists($pathUser . '/' . getInfoLogin()->picture) && getInfoLogin()->picture != 'default.png') {
                    File::delete($pathUser . '/' . getInfoLogin()->picture);
                }
                $pathTeacher = public_path('assets/images/teachers');
                if (file_exists($pathTeacher . '/' . $teacher->picture) && $teacher->picture != 'default.png') {
                    File::delete($pathTeacher . '/' . $teacher->picture);
                }
                $fileUser = $request->file('picture');
                $fileTeacher = $request->file('picture');
                $fileNameUser = 'users_' . rand(0, 999999999);
                $fileNameTeacher = 'teachers_' . rand(0, 999999999);
                $fileNameUser .= '_' . rand(0, 9999999999) . '.' . $fileUser->getClientOriginalExtension();
                $fileNameTeacher .= '_' . rand(0, 9999999999) . '.' . $fileTeacher->getClientOriginalExtension();

                Storage::disk('public')->put('assets/images/users/' . $fileNameUser, file_get_contents($fileUser));
                Storage::disk('public')->put('assets/images/teachers/' . $fileNameTeacher, file_get_contents($fileTeacher));
            } else {
                $fileNameUser = 'default.png';
                $fileNameTeacher = 'default.png';
            }
            // update teacher
            $teacher->update([
                'identity_number'   => $request->identity_number,
                'name' => $request->name,
                'gender' => $request->gender,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'birthplace' => $request->birthplace,
                'birthdate' => $request->birthdate,
                'address' => $request->address,
                'year_of_entry' => $request->year_of_entry,
                'last_education' => $request->last_education,
                'picture' => $fileNameTeacher,
            ]);
            // update user
            getInfoLogin()->update([
                'name' => $request->name,
                'email' => $request->email,
                'username' => $request->identity_number,
                'picture' => $fileNameUser,
            ]);
            return \response()->json([
                'status' => 'success',
                'message' => 'Profil berhasil diperbarui',
            ]);
        } catch (\Exception $e) {
            //throw $th;
            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
