<?php

namespace App\Http\Controllers\Classroom;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ClassroomController extends Controller
{

    public function index(Course $course)
    {
        $data = [
            'title' => 'Kelas',
            'course' => $course,
            'mods' => 'classroom',
        ];
        return view($this->defaultLayout, $data);
    }

    public function signinClassroom(Course $course)
    {
        try {
            if ($course->count() > 0) {
                if ($course->status == 'open') {
                    Session::put('course', $course);
                    return redirect()->route('classroom.home', ['course' => hashId($course->id)]);
                } else {
                    return \redirect()->back();
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Kelas tidak ditemukan'
                ], 404);
            }
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }

    public function signoutClassroom()
    {
        Session::forget('course');
        if (!Session::has('course')) {
            return \redirect()->route('teachers.dashboard');
        }
    }
}
