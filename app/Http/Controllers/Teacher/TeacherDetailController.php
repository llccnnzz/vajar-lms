<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\StudentClass;
use App\Models\StudyYear;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class TeacherDetailController extends Controller
{
    public function index(Teacher $teacher)
    {
        $data = [
            'title' => $teacher->name,
            'mods' => 'teacher_detail',
            'teacher' => $teacher,
            'courses' => $this->getCourses($teacher),
            'courseCount' => $this->getCourseCount($teacher),
            'classCount' => $this->getClassCount($teacher),
            'studentCount' => $this->getStudentCount($teacher),
            'majorCount' => $this->getMajorCount($teacher),
            'totalBooks' => $this->getTotalBooks(),
            'availableBooks' => $this->getAvailableBooks(),
            'myLoans' => $this->getMyLoans($teacher)
        ];

        return view($this->defaultLayout('teacher.detail'), $data);
    }

    public function getHistoryData(Teacher $teacher)
    {
        return DataTables::of(
            Course::whereHas('teacher', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })->with(['subject', 'studyYear', 'classGroup'])->orderBy('created_at', 'DESC')->get(),
        )
            ->addColumn('course_name', function ($course) {
                return $course->classGroup->major->short_name.' '.$course->classGroup->degree->degree.' '.$course->classGroup->name.'_'.$course->subject->name;
            })
            ->addColumn('study_year', function ($course) {
                return $course->studyYear->year;
            })
            ->addColumn('class_group', function ($course) {
                return $course->classGroup->degree->degree.'  '.$course->classGroup->name;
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

    protected function getCourses(Teacher $teacher)
    {
        return Course::where('teacher_id', $teacher->id)
            ->where(['study_year_id' => \getStudyYear()->id, 'semester' => \getStudyYear()->semester])
            ->with(['teacher', 'subject', 'classGroup.studentClass', 'classGroup.major', 'classGroup.degree', 'studyYear', 'basicComptence'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    protected function getCourseCount(Teacher $teacher)
    {
        return Course::select('subject_id')
            ->where(['teacher_id' => $teacher->id, 'study_year_id' => \getStudyYear()->id])
            ->groupBy('subject_id')
            ->count();
    }

    protected function getClassCount(Teacher $teacher)
    {
        return Course::select('class_group_id')
            ->where(['teacher_id' => $teacher->id, 'study_year_id' => \getStudyYear()->id])
            ->groupBy('class_group_id')
            ->count();
    }

    protected function getStudentCount(Teacher $teacher)
    {
        $classGroups = Course::select('class_group_id')
            ->where(['teacher_id' => $teacher->id, 'study_year_id' => \getStudyYear()->id])
            ->groupBy('class_group_id')
            ->get();

        $studentCount = 0;
        foreach ($classGroups as $class) {
            $studentCount += StudentClass::where([
                'class_group_id' => $class->class_group_id,
                'study_year_id' => getStudyYear()->id
            ])->count();
        }
        return $studentCount;
    }

    protected function getMajorCount(Teacher $teacher)
    {
        $classGroups = Course::select('class_group_id')
            ->where(['teacher_id' => $teacher->id, 'study_year_id' => \getStudyYear()->id])
            ->groupBy('class_group_id')
            ->get();

        $majors = [];
        foreach ($classGroups as $class) {
            $classGroup = ClassGroup::find($class->class_group_id);
            if ($classGroup && ! in_array($classGroup->major_id, $majors)) {
                $majors[] = $classGroup->major_id;
            }
        }
        return count($majors);
    }

    protected function getTotalBooks()
    {
        return Book::count();
    }

    protected function getAvailableBooks()
    {
        return Book::where('available_quantity', '>', 0)->count();
    }

    protected function getMyLoans(Teacher $teacher)
    {
        return BookLoan::where('teacher_id', $teacher->id)
            ->whereIn('status', ['borrowed', 'pending'])
            ->count();
    }
}
