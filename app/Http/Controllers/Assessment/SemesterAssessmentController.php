<?php

namespace App\Http\Controllers\Assessment;

use App\Exports\StudentSemesterAssessmentExport;
use App\Exports\MultipleSubjectSemesterAssessmentExport;
use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\SemesterAssessment;
use App\Models\Student;
use App\Models\StudyYear;
use App\Services\SemesterAssessmentCalculationService;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\DataTables;
use PDF;

class SemesterAssessmentController extends Controller
{
    public function index()
    {
        $data = [
            'title' => getMenuLabel('nilai-semester'),
            'mods' => 'student_assessment_semester',
            'studyYear' => StudyYear::all(),
            'classGroup' => ClassGroup::where('status', true)->withActiveMajor()->with('degree')->get(),
        ];
        return view($this->defaultLayout('assessment.semester_assessment.index'), $data);
    }

    public function getData(Request $request)
    {
        if (($request->course != null || $request->course != '') && ($request->periode != null || $request->periode != '')) {
            $courseId = Hashids::decode($request->course)[0];
            $periodeId = Hashids::decode($request->periode)[0];
            
            // Get course with weight columns
            $course = Course::where('id', $courseId)->first();
            
            if (!$course) {
                return DataTables::of([])->make();
            }
            
            // Get study year
            $studyYear = StudyYear::where('id', $periodeId)->first();
            
            if (!$studyYear) {
                return DataTables::of([])->make();
            }
            
            // Get all students in the class group for this course
            $students = Student::whereHas('studentClass', function ($q) use ($course, $periodeId) {
                $q->where('class_group_id', $course->class_group_id)
                  ->where('study_year_id', $periodeId);
            })->get();
            
            $calculationService = new SemesterAssessmentCalculationService();
            $semester = $request->semester;
            
            return DataTables::of($students)->addColumn('identity_number', function ($student) {
                return $student->identity_number;
            })->addColumn('student_name', function ($student) {
                return $student->name;
            })->addColumn('gender', function ($student) {
                return $student->gender == 'male' ? 'L' : 'P';
            })->addColumn('status', function ($student) {
                return $student->status;
            })->addColumn('birthday', function ($student) {
                return $student->birthplace . ', ' . $student->birthdate;
            })->addColumn('score', function ($student) use ($course, $studyYear, $semester, $calculationService) {
                $calculation = $calculationService->calculateFinalScore($course, $student, $studyYear, $semester);
                return $calculation['final_score'];
            })->make();
        } else {
            return DataTables::of([])->make();
        }
    }

    public function getCourse(Request $request)
    {
        try {
            $classGroupId = Hashids::decode($request->classGroup)[0];
            $periodeId = Hashids::decode($request->periode)[0];
            $course = Course::where(['class_group_id' => $classGroupId, 'study_year_id' => $periodeId, 'semester' => $request->semester])->with('subject')->get();
            return response()->json([
                'status' => 'success',
                'data' => $course,
            ]);
        } catch (\Exception $e) {
            return \response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace(),
            ], 500);
        }
    }

    public function getAvailableCourses(Request $request)
    {
        try {
            if (!$request->has(['classGroup', 'periode', 'semester'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Missing required parameters',
                    'data' => []
                ], 400);
            }

            $classGroupId = Hashids::decode($request->classGroup)[0];
            $periodeId = Hashids::decode($request->periode)[0];
            
            $courses = Course::where([
                'class_group_id' => $classGroupId,
                'study_year_id' => $periodeId,
                'semester' => $request->semester
            ])
            ->with('subject')
            ->orderBy('id')
            ->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $courses,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    protected function exportPdf($data, $studyYear, $semester, $course)
    {
        $pdf = PDF::loadview('assessment.semester_assessment.exports.pdf', ['data' => $data,  'course' => $course, 'studyYear' => $studyYear, 'semester' => $semester]);
        return $pdf->download('Nilai Semester.pdf');
    }
    protected function exportExcel($data, $studyYear, $semester, $course)
    {
        $assessmentData = [
            'data' => $data,
            'semester' => $semester,
            'course' => $course,
            'studyYear' => $studyYear
        ];
        return Excel::download(new StudentSemesterAssessmentExport($assessmentData), 'Nilai Semester.xlsx');
    }

    public function export(Request $request)
    {
        // Check if multiple courses are selected
        if ($request->has('courses') && is_array($request->courses) && count($request->courses) > 0) {
            // Multiple courses PDF
            if ($request->type == 'pdf') {
                return $this->exportMultipleCoursesPdf($request);
            }
            // Multiple courses Excel
            return $this->exportMultipleCourses($request);
        }
        
        // Single course export (backward compatibility)
        if (isset($request->periode) && isset($request->course) && isset($request->semester) && isset($request->type)) {
            $courseId = Hashids::decode($request->course)[0];
            $periodeId = Hashids::decode($request->periode)[0];
            $course = Course::where('id', $courseId)->with(['classGroup.degree'])->first();
            $studyYear = StudyYear::where('id', $periodeId)->first();
            
            if (!$course || !$studyYear) {
                return redirect()->route('semester-assessment');
            }
            
            // Get all students in the class group for this course
            $students = Student::whereHas('studentClass', function ($q) use ($course, $periodeId) {
                $q->where('class_group_id', $course->class_group_id)
                  ->where('study_year_id', $periodeId);
            })->get();
            
            // Calculate scores for each student
            $calculationService = new SemesterAssessmentCalculationService();
            $semester = $request->semester;
            
            $data = $students->map(function ($student) use ($course, $studyYear, $semester, $calculationService) {
                $calculation = $calculationService->calculateFinalScore($course, $student, $studyYear, $semester);
                return (object) [
                    'student' => $student,
                    'score' => $calculation['final_score'],
                    'calculation' => $calculation
                ];
            });
            
            if ($request->type == 'excel') {
                return self::exportExcel($data, $studyYear, $request->semester, $course);
            } else {
                return self::exportPdf($data, $studyYear, $request->semester, $course);
            }
        } else {
            return redirect()->route('semester-assessment');
        }
    }

    protected function exportMultipleCourses(Request $request)
    {
        try {
            $periodeId = Hashids::decode($request->periode)[0];
            $studyYear = StudyYear::where('id', $periodeId)->first();
            
            if (!$studyYear) {
                return redirect()->route('semester-assessment')
                    ->with('error', 'Tahun ajaran tidak ditemukan');
            }
            
            // Decode course IDs
            $courseIds = array_map(function($hashid) {
                return Hashids::decode($hashid)[0];
            }, $request->courses);
            
            // Get courses with relations
            $courses = Course::whereIn('id', $courseIds)
                ->with(['classGroup.degree', 'subject'])
                ->get();
            
            if ($courses->isEmpty()) {
                return redirect()->route('semester-assessment')
                    ->with('error', 'Mata pelajaran tidak ditemukan');
            }
            
            // Get first course to determine class group
            $firstCourse = $courses->first();
            
            // Get all students in the class group
            $students = Student::whereHas('studentClass', function ($q) use ($firstCourse, $periodeId) {
                $q->where('class_group_id', $firstCourse->class_group_id)
                  ->where('study_year_id', $periodeId);
            })->get();
            
            // Calculation service
            $calculationService = new SemesterAssessmentCalculationService();
            $semester = $request->semester;
            
            // Generate filename
            $semesterName = $semester == 1 ? 'Ganjil' : 'Genap';
            $className = $firstCourse->classGroup->degree->degree . ' ' . $firstCourse->classGroup->name;
            $filename = "Nilai Semester {$semesterName} - {$className} - TA {$studyYear->year}.xlsx";
            
            // Create multi-sheet export
            return Excel::download(
                new MultipleSubjectSemesterAssessmentExport($courses, $studyYear, $semester, $students, $calculationService),
                $filename
            );
            
        } catch (\Exception $e) {
            return redirect()->route('semester-assessment')
                ->with('error', 'Gagal export: ' . $e->getMessage());
        }
    }

    protected function exportMultipleCoursesPdf(Request $request)
    {
        try {
            $periodeId = Hashids::decode($request->periode)[0];
            $studyYear = StudyYear::where('id', $periodeId)->first();
            
            if (!$studyYear) {
                return redirect()->route('semester-assessment')
                    ->with('error', 'Tahun ajaran tidak ditemukan');
            }
            
            // Decode course IDs
            $courseIds = array_map(function($hashid) {
                return Hashids::decode($hashid)[0];
            }, $request->courses);
            
            // Get courses with relations
            $courses = Course::whereIn('id', $courseIds)
                ->with(['classGroup.degree', 'subject'])
                ->get();
            
            if ($courses->isEmpty()) {
                return redirect()->route('semester-assessment')
                    ->with('error', 'Mata pelajaran tidak ditemukan');
            }
            
            // Get first course to determine class group
            $firstCourse = $courses->first();
            $classGroup = $firstCourse->classGroup;
            
            // Get all students in the class group
            $students = Student::whereHas('studentClass', function ($q) use ($firstCourse, $periodeId) {
                $q->where('class_group_id', $firstCourse->class_group_id)
                  ->where('study_year_id', $periodeId);
            })->get();
            
            // Calculation service
            $calculationService = new SemesterAssessmentCalculationService();
            $semester = $request->semester;
            
            // Prepare data for each course
            $coursesData = [];
            foreach ($courses as $course) {
                $data = $students->map(function ($student) use ($course, $studyYear, $semester, $calculationService) {
                    $calculation = $calculationService->calculateFinalScore($course, $student, $studyYear, $semester);
                    return (object) [
                        'student' => $student,
                        'score' => $calculation['final_score'],
                        'calculation' => $calculation
                    ];
                });
                
                $coursesData[] = [
                    'course' => $course,
                    'students' => $data
                ];
            }
            
            // Generate filename
            $semesterName = $semester == 1 ? 'Ganjil' : 'Genap';
            $className = $classGroup->degree->degree . ' ' . $classGroup->name;
            $filename = "Nilai_Semester_{$semesterName}_{$className}_TA_{$studyYear->year}.pdf";
            
            // Generate PDF with all courses
            $pdf = PDF::loadView('assessment.semester_assessment.exports.pdf_multiple', [
                'coursesData' => $coursesData,
                'studyYear' => $studyYear,
                'semester' => $semester,
                'classGroup' => $classGroup
            ]);
            
            $pdf->setPaper('A4', 'portrait');
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            return redirect()->route('semester-assessment')
                ->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }
}
