<?php

namespace App\Http\Controllers\Course;

use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\StudyYear;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class CourseController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Course',
            'mods' => 'course',
            'studyYear' => StudyYear::all(),
            'classGroup' => ClassGroup::with(['degree', 'major'])->get(),
        ];

        return view($this->defaultLayout, $data);
    }

    public function getData()
    {
        return DataTables::of(
            Course::with(['subject', 'studyYear', 'classGroup', 'teacher'])->orderBy('created_at', 'DESC')->get()
        )
            ->addColumn('teacher_name', function ($course) {
                return $course->teacher->name;
            })
            ->addColumn('identity_number', function ($course) {
                return $course->teacher->identity_number;
            })
            ->addColumn('teacher_picture', function ($course) {
                return $course->teacher->picture;
            })
            ->addColumn('course_name', function ($course) {
                return $course->classGroup->major->short_name . ' ' . $course->classGroup->degree->degree . ' ' . $course->classGroup->name . '_' . $course->subject->name;
            })
            ->addColumn('study_year', function ($course) {
                return $course->studyYear->year;
            })
            ->addColumn('class_group', function ($course) {
                return $course->classGroup->degree->degree . '  ' . $course->classGroup->name;
            })
            ->addColumn('student_count', function ($course) {
                return isset($course->classGroup->studentClass) ? $course->classGroup->studentClass->count() : '0';
            })
            ->addColumn('kd_count', function ($course) {
                return isset($course->basicCompetence) ? $course->basicCompetence->count() : '0';
            })
            ->addColumn('grade', function ($course) {
                return $course->subject->grade;
            })
            ->addColumn('hashid', function ($course) {
                return Hashids::encode($course->id);
            })->make();
    }

    public function destroy(Course $course)
    {
        try {
            $course->delete();
            return response()->json([
                'message' => 'Data telah dihapus'
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() == '23000') {
                return response()->json([
                    'message' => 'Data tidak dapat dihapus karena sudah digunakan'
                ], 500);
            } else {
                return response()->json([
                    'message' => $e->getMessage(),
                    'trace' => $e->getTrace()
                ]);
            }
        }
    }

    public function multipleDelete(Request $request)
    {
        try {
            $id = [];
            foreach ($request->hashid as $hashid) {
                array_push($id, Hashids::decode($hashid));
            }
            Course::destroy($id);
            return response()->json([
                'message' => 'Data telah dihapus'
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() == '23000') {
                return response()->json([
                    'message' => 'Data tidak dapat dihapus karena sudah digunakan'
                ], 500);
            } else {
                return response()->json([
                    'message' => $e->getMessage(),
                    'trace' => $e->getTrace()
                ]);
            }
        }
    }
}
