<?php

namespace App\Http\Controllers\Classroom\SemesterAssessment;

use App\Exports\SemesterAssessmentExport;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\SemesterAssessment;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class SemesterAssessmentController extends Controller
{

    public function index()
    {
        $data = [
            'title' => getMenuLabel('penilaian-semester'),
            'mods' => 'semester_assessment'
        ];

        return view($this->defaultLayout('classroom.semester-assessment.index'), $data);
    }

    public function getData(Course $course)
    {
        if(\Request::ajax()){
            return DataTables::of(Student::whereHas('studentClass', function($q) use ($course){
                $q->where('class_group_id', $course->class_group_id);
            })->with(['semesterAssessment' => function($q) use ($course){
                $q->where([
                    'course_id' => $course->id,
                    'study_year_id' => getStudyYear()->id,
                    'semester' => getStudyYear()->semester
                ]);
            }]))->addColumn('ttl', function($q){
                return $q->birthplace .', '. Carbon::parse($q->birthdate)->format('d M Y');
            })->make();
        } else {
            abort(403);
        }
    }

    public function storeOrUpdate(Course $course, Request $request)
    {
        if(\Request::ajax()){
            try {
                foreach($request->student_id as $key=>$val){
                    $score = $request->score[$key] !== null && $request->score[$key] !== '' ? $request->score[$key] : 0;

                    $check = SemesterAssessment::where([
                        'course_id' => $course->id,
                        'student_id' => Hashids::decode($request->student_id[$key])[0],
                        'study_year_id' => getStudyYear()->id,
                        'semester' => getStudyYear()->semester
                    ]);

                    if($check->count() > 0){
                        $data = $check->first();

                        if($data->score != $score){
                            $check->update([
                                'score' => $score
                            ]);
                        }
                    } else {
                        SemesterAssessment::create([
                            'course_id' => $course->id,
                            'student_id' => Hashids::decode($request->student_id[$key])[0],
                            'study_year_id' => getStudyYear()->id,
                            'semester' => getStudyYear()->semester,
                            'score' => $score
                        ]);
                    }
                }

                return response()->json([
                    'message' => 'Data telah ditambahkan'
                ]);
            } catch(\Exception $e){
                return response()->json([
                    'message' => $e->getMessage(),
                    'trace' => $e->getTrace()
                ], 500);
            }
        } else {
            abort(403);
        }
    }

    public function export(Course $course)
    {
        $filename = 'Nilai Semester '. (getStudyYear()->semester % 2 == 0 ? 'Genap' : 'Ganjil') .' Kelas '. $course->classGroup->degree->number .' '. $course->classGroup->name .'_'. $course->subject->name .' Tahun Ajaran '. getStudyYear()->year .'.xlsx';
        return Excel::download(new SemesterAssessmentExport($course, getStudyYear()), $filename);
    }

}
