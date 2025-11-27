<?php

namespace App\Http\Controllers\ClassAttendance;

use App\Exports\AdminClassAttendanceExport;
use App\Exports\MultipleSubjectClassAttendanceExport;
use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\Student;
use App\Models\StudyYear;
// use Hashids\Hashids;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use PDF;
use Excel;

class ClassAttendanceController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Absensi Kelas Ajar',
            'mods' => 'admin_class_attendance',
            'studyYear' => StudyYear::all(),
            'classGroup' => ClassGroup::whereStatus(true)->with('degree')->get()
        ];

        return view($this->defaultLayout('class_attendance.index'), $data);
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

    public function getData($classGroup, $course, $studyYear, $semester)
    {
        if (\Request::ajax()) {

            $data = [
                'studyYear' => StudyYear::find(Hashids::decode($studyYear)[0]),
                'course' => Course::where(['class_group_id' => hashId($classGroup, 'decode')[0], 'study_year_id' => hashId($studyYear, 'decode')[0], 'semester' => $semester])->first(),
                'students' => Student::whereHas('studentClass', function ($q) use ($studyYear, $classGroup) {
                    $q->where(['class_group_id' => hashId($classGroup, 'deocde')[0], 'study_year_id' => Hashids::decode($studyYear)[0]]);
                })->with(['attendance' => function ($q) use ($course) {
                    $q->whereCourseId(hashId($course, 'decode')[0]);
                    $q->whereType('course');
                }])->get()
            ];

            return view('class_attendance.view-attendance', $data);
        } else {
            abort(403);
        }
    }

    public function printPdf($classGroup, $course, $studyYear, $semester)
    {
        $data = [
            'title' => 'Cetak Presensi Kelas Ajar',
            'studyYear' => StudyYear::find(Hashids::decode($studyYear)[0]),
            'course' => Course::where(['class_group_id' => hashId($classGroup, 'decode')[0], 'study_year_id' => hashId($studyYear, 'decode')[0], 'semester' => $semester, 'id' => hashId($course, 'decode')[0]])->with('subject')->first(),
            'students' => Student::whereHas('studentClass', function ($q) use ($studyYear, $classGroup) {
                $q->where(['class_group_id' => hashId($classGroup, 'deocde')[0], 'study_year_id' => Hashids::decode($studyYear)[0]]);
            })->with(['attendance' => function ($q) use ($course) {
                $q->whereCourseId(hashId($course, 'decode')[0]);
                $q->whereType('course');
            }])->get()
        ];

        $customPaper = array(0, 0, 612.283, 790.866);
        $pdf = PDF::loadview('class_attendance.print-pdf', $data)->setPaper($customPaper, 'landscape');
        return $pdf->stream();
    }

    public function printExcel($classGroup, $course, $year, $semester)
    {
        $studyYear = StudyYear::find(Hashids::decode($year)[0]);
        $classRoom = Course::where(['class_group_id' => hashId($classGroup, 'decode')[0], 'study_year_id' => hashId($year, 'decode')[0], 'semester' => $semester, 'id' => hashId($course, 'decode')[0]])->with('subject')->first();

        $filename = 'Presensi Kelas Ajar (' . $classRoom->classGroup->degree->degree . ')  ' . $classRoom->classGroup->name . ' Tahun Ajaran ' . $studyYear->year . '-' . ($studyYear->year + 1) . ' Semester ' . ($studyYear->semester == 1 ? ' Ganjil ' : ' Genap ') . '.xlsx';
        return Excel::download(new AdminClassAttendanceExport($classGroup, $course, $year, $semester), $filename);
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

    public function export(Request $request)
    {
        // Multiple courses selected
        if ($request->has('courses') && is_array($request->courses) && count($request->courses) > 0) {
            if ($request->type == 'pdf') {
                return $this->exportMultipleCoursesPdf($request);
            }
            return $this->exportMultipleCoursesExcel($request);
        }

        // No courses selected
        return redirect()->route('admin.class-attendance')
            ->with('error', 'Silakan pilih minimal 1 mata pelajaran');
    }

    protected function exportMultipleCoursesExcel(Request $request)
    {
        try {
            $periodeId = Hashids::decode($request->year)[0];
            $studyYear = StudyYear::where('id', $periodeId)->first();
            
            if (!$studyYear) {
                return redirect()->route('admin.class-attendance')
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
                return redirect()->route('admin.class-attendance')
                    ->with('error', 'Mata pelajaran tidak ditemukan');
            }
            
            // Get first course to determine class group
            $firstCourse = $courses->first();
            $classGroup = $firstCourse->classGroup;
            
            // Generate filename
            $semesterName = $request->semester == 1 ? 'Ganjil' : 'Genap';
            $className = $classGroup->degree->degree . ' ' . $classGroup->name;
            $filename = "Presensi Kelas Ajar ({$className}) TA {$studyYear->year}-" . ($studyYear->year + 1) . " Semester {$semesterName}.xlsx";
            
            // Create multi-sheet export
            return Excel::download(
                new MultipleSubjectClassAttendanceExport($courses, $request->classGroup, $request->year, $request->semester),
                $filename
            );
            
        } catch (\Exception $e) {
            return redirect()->route('admin.class-attendance')
                ->with('error', 'Gagal export: ' . $e->getMessage());
        }
    }

    protected function exportMultipleCoursesPdf(Request $request)
    {
        try {
            $periodeId = Hashids::decode($request->year)[0];
            $studyYear = StudyYear::where('id', $periodeId)->first();
            
            if (!$studyYear) {
                return redirect()->route('admin.class-attendance')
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
                return redirect()->route('admin.class-attendance')
                    ->with('error', 'Mata pelajaran tidak ditemukan');
            }
            
            // Get first course to determine class group
            $firstCourse = $courses->first();
            $classGroup = $firstCourse->classGroup;
            
            // Prepare data for each course
            $coursesData = [];
            foreach ($courses as $course) {
                $students = Student::whereHas('studentClass', function ($q) use ($firstCourse, $periodeId) {
                    $q->where(['class_group_id' => $firstCourse->class_group_id, 'study_year_id' => $periodeId]);
                })->with(['attendance' => function ($q) use ($course) {
                    $q->whereCourseId($course->id);
                    $q->whereType('course');
                }])->get();
                
                $coursesData[] = [
                    'course' => $course,
                    'students' => $students
                ];
            }
            
            // Generate filename
            $semesterName = $request->semester == 1 ? 'Ganjil' : 'Genap';
            $className = $classGroup->degree->degree . ' ' . $classGroup->name;
            $filename = "Presensi_Kelas_Ajar_{$className}_TA_{$studyYear->year}_Semester_{$semesterName}.pdf";
            
            // Generate PDF with all courses (landscape)
            $customPaper = array(0, 0, 612.283, 790.866);
            $pdf = PDF::loadView('class_attendance.print-pdf-multiple', [
                'coursesData' => $coursesData,
                'studyYear' => $studyYear,
                'semester' => $request->semester,
                'classGroup' => $classGroup
            ])->setPaper($customPaper, 'landscape');
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            return redirect()->route('admin.class-attendance')
                ->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }
}
