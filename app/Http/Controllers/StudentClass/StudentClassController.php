<?php

namespace App\Http\Controllers\StudentClass;

use App\Exports\StudentClassExport;
use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\Student;
use App\Models\StudyYear;
use Exception;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class StudentClassController extends Controller
{
    public function index()
    {
        $currentStudyYear = getStudyYear();
        
        $data = [
            'title' => getMenuLabel('kelas-siswa'),
            'mods' => 'student_class',
            'studyYears' => StudyYear::orderBy('year', 'desc')->get(),
            'currentStudyYear' => $currentStudyYear,
        ];

        return view($this->defaultLayout('student_class.index'), $data);
    }

    public function getData(Request $request)
    {
        // Get study year ID from request or default to current
        $studyYearId = $request->has('study_year_id') && $request->study_year_id != '' 
            ? Hashids::decode($request->study_year_id)[0] 
            : getStudyYear()->id;

        return DataTables::of(ClassGroup::withActiveMajor()->with(['degree', 'major'])->orderBy('created_at', 'DESC')->get())
            ->addColumn('degree', function ($data) {
                return $data->degree->degree;
            })
            ->addColumn('major', function ($data) {
                return $data->major->name;
            })
            ->addColumn('studentCount', function ($data) use ($studyYearId) {
                return $data->studentClass->where('study_year_id', $studyYearId)->count();
            })
            ->addColumn('hashid', function ($data) {
                return Hashids::encode($data->id);
            })->make();
    }

    public function getStudentClass(ClassGroup $classGroup)
    {
        try {
            $studentClass = Student::whereHas('studentClass', function ($q) use ($classGroup) {
                $q->where('study_year_id', \getStudyYear()->id);
                $q->where('class_group_id', $classGroup->id);
            })->whereHas('studentClass', function ($q) use ($classGroup) {
                $q->where('class_group_id', $classGroup->id);
            })->get();

            return \response()->json([
                'status' => 'success',
                'data' => $studentClass,
                'class' => $classGroup,
                'degree' => $classGroup->degree,
            ], 200);
        } catch (Exception $e) {
            return \response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }

    public function export(Request $request)
    {
        // Get study year ID from request or default to current
        $studyYearId = $request->has('study_year_id') && $request->study_year_id != '' 
            ? Hashids::decode($request->study_year_id)[0] 
            : getStudyYear()->id;
        
        $studyYear = StudyYear::find($studyYearId);
        $fileName = 'Data Kelas Siswa - TA ' . $studyYear->year . '-' . ($studyYear->year + 1) . '.xlsx';
        
        return Excel::download(new StudentClassExport($studyYearId), $fileName);
    }
}
