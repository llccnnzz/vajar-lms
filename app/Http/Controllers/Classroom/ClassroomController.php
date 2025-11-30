<?php

namespace App\Http\Controllers\Classroom;

use App\Http\Controllers\Controller;
use App\Models\AssignmentDetail;
use App\Models\BasicCompetence;
use App\Models\CoreCompetence;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ClassroomController extends Controller
{

    public function index(Course $course)
    {
        $data = [
            'title' => getMenuLabel('home-classroom'),
            'classGroup' => $course->classGroup->major->short_name . ' ' . $course->classGroup->degree->degree . ' ' . $course->classGroup->name . '_' . $course->subject->name,
            'course' => $course,
            'mods' => 'classroom',
            'basicComptenceWithCount' => self::basicCompetence($course),
            'coreCompetence' => CoreCompetence::all(),
            'studentCount' => $course->classGroup->studentClass->count(),
        ];
        return view($this->defaultLayout, $data);
    }

    protected function basicCompetence($course)
    {
        $data = [];
        $basicComptence = BasicCompetence::where('course_id', $course->id)->with('coreCompetence')->get();
        $assignmentDetail = AssignmentDetail::whereHas('assignment', function ($q) use ($course) {
            $q->where('course_id', $course->id);
        })->get();

        $knowledgeCount = 0;
        $skillCount = 0;
        foreach ($basicComptence as $bcIdx => $bc) {
            foreach ($assignmentDetail as $adIdx => $ad) {
                if ($bc->id == $ad->basic_competence_id) {
                    if ($ad->assignment->type == 'knowledge') {
                        $knowledgeCount++;
                    } else {
                        $skillCount++;
                    }
                }
            }
            $data[] = [
                'code' => $bc->coreCompetence->code . '.' . $bc->code,
                'teachingMaterial' => $bc->teachingMaterial->count(),
                'knowledge' => $knowledgeCount,
                'skill' => $skillCount,
            ];
            $knowledgeCount = 0;
            $skillCount = 0;
        }

        return $data;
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
