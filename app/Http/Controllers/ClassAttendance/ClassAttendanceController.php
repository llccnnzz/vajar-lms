<?php

namespace App\Http\Controllers\ClassAttendance;

use App\Exports\AdminClassAttendanceExport;
use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\Student;
use App\Models\StudyYear;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Vinkla\Hashids\Facades\Hashids;

class ClassAttendanceController extends Controller
{
    public function index()
    {
        $data = [
            'title' => getMenuLabel('presensi-kelas-ajar'),
            'mods' => 'admin_class_attendance',
            'studyYear' => StudyYear::all(),
            'classGroup' => ClassGroup::whereStatus(true)->withActiveMajor()->with('degree')->get()
        ];

        return view($this->defaultLayout('class_attendance.index'), $data);
    }

    public function getCourse(Request $request)
    {
        try {
            $classGroupIds = explode(',', $request->classGroup);
            $decodedClassGroupIds = array_map(function ($id) {
                return Hashids::decode($id)[0];
            }, $classGroupIds);
            $periodeId = Hashids::decode($request->periode)[0];
            $course = Course::whereIn('class_group_id', $decodedClassGroupIds)
                ->where('study_year_id', $periodeId)
                ->where('semester', $request->semester)
                ->with('subject', 'classGroup.degree')
                ->get();

            // Add class group hashid to each course for validation
            $course->map(function ($item) {
                $item->class_group_hashid = Hashids::encode($item->class_group_id);
                return $item;
            });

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
            $classGroupIds = explode(',', $classGroup);
            $decodedClassGroupIds = array_map(function ($id) {
                $decoded = hashId($id, 'decode');
                return ! empty($decoded) ? $decoded[0] : null;
            }, $classGroupIds);
            $decodedClassGroupIds = array_filter($decodedClassGroupIds);

            // Handle nested comma-separated course IDs
            $courseIds = [];
            foreach (explode(',', $course) as $courseId) {
                // Check if this ID contains more commas (nested)
                if (strpos($courseId, ',') !== false) {
                    $courseIds = array_merge($courseIds, explode(',', $courseId));
                } else {
                    $courseIds[] = $courseId;
                }
            }

            $decodedCourseIds = array_map(function ($id) {
                $decoded = hashId($id, 'decode');
                return ! empty($decoded) ? $decoded[0] : null;
            }, $courseIds);
            $decodedCourseIds = array_filter($decodedCourseIds);

            $decodedYear = Hashids::decode($studyYear);
            if (empty($decodedYear)) {
                return view('class_attendance.view-attendance', [
                    'studyYear' => new \stdClass(),
                    'course' => null,
                    'students' => collect(),
                    'isMultiple' => false,
                    'groupedData' => []
                ]);
            }

            $studyYearObj = StudyYear::find($decodedYear[0]);
            $isMultiple = count($classGroupIds) > 1 || count($courseIds) > 1;

            // If multiple, prepare grouped data by course
            $groupedData = [];
            if ($isMultiple) {
                $courses = Course::whereIn('class_group_id', $decodedClassGroupIds)
                    ->where('study_year_id', hashId($studyYear, 'decode')[0])
                    ->where('semester', $semester)
                    ->whereIn('id', $decodedCourseIds)
                    ->with('subject', 'classGroup.degree')
                    ->get();

                foreach ($courses as $courseItem) {
                    $students = Student::whereHas('studentClass', function ($q) use ($studyYear, $courseItem) {
                        $q->where('class_group_id', $courseItem->class_group_id);
                        $q->where('study_year_id', Hashids::decode($studyYear)[0]);
                    })->with(['attendance' => function ($q) use ($courseItem) {
                        $q->where('course_id', $courseItem->id);
                        $q->whereType('course');
                    }])->get();

                    $groupedData[] = [
                        'course' => $courseItem,
                        'students' => $students
                    ];
                }
            }

            $data = [
                'studyYear' => $studyYearObj,
                'course' => $isMultiple ? null : Course::whereIn('class_group_id', $decodedClassGroupIds)
                    ->where('study_year_id', hashId($studyYear, 'decode')[0])
                    ->where('semester', $semester)
                    ->with('subject', 'classGroup.degree')
                    ->first(),
                'students' => $isMultiple ? collect() : Student::whereHas('studentClass', function ($q) use ($studyYear, $decodedClassGroupIds) {
                    $q->whereIn('class_group_id', $decodedClassGroupIds);
                    $q->where('study_year_id', Hashids::decode($studyYear)[0]);
                })->with(['attendance' => function ($q) use ($decodedCourseIds) {
                    $q->whereIn('course_id', $decodedCourseIds);
                    $q->whereType('course');
                }])->get(),
                'isMultiple' => $isMultiple,
                'groupedData' => $groupedData
            ];

            return view('class_attendance.view-attendance', $data);
        } else {
            abort(403);
        }
    }

    public function printPdf($classGroup, $course, $studyYear, $semester)
    {
        $classGroupIds = explode(',', $classGroup);
        $decodedClassGroupIds = array_map(function ($id) {
            $decoded = hashId($id, 'decode');
            return ! empty($decoded) ? $decoded[0] : null;
        }, $classGroupIds);
        $decodedClassGroupIds = array_filter($decodedClassGroupIds);

        // Handle nested comma-separated course IDs
        $courseIds = [];
        foreach (explode(',', $course) as $courseId) {
            if (strpos($courseId, ',') !== false) {
                $courseIds = array_merge($courseIds, explode(',', $courseId));
            } else {
                $courseIds[] = $courseId;
            }
        }

        $decodedCourseIds = array_map(function ($id) {
            $decoded = hashId($id, 'decode');
            return ! empty($decoded) ? $decoded[0] : null;
        }, $courseIds);
        $decodedCourseIds = array_filter($decodedCourseIds);

        $decodedYear = Hashids::decode($studyYear);
        $studyYearObj = ! empty($decodedYear) ? StudyYear::find($decodedYear[0]) : null;
        $isMultiple = count($classGroupIds) > 1 || count($courseIds) > 1;

        // If multiple, prepare grouped data by course
        $groupedData = [];
        if ($isMultiple) {
            $courses = Course::whereIn('class_group_id', $decodedClassGroupIds)
                ->where('study_year_id', hashId($studyYear, 'decode')[0])
                ->where('semester', $semester)
                ->whereIn('id', $decodedCourseIds)
                ->with('subject', 'classGroup.degree')
                ->get();

            foreach ($courses as $courseItem) {
                $students = Student::whereHas('studentClass', function ($q) use ($studyYear, $courseItem) {
                    $q->where('class_group_id', $courseItem->class_group_id);
                    $q->where('study_year_id', Hashids::decode($studyYear)[0]);
                })->with(['attendance' => function ($q) use ($courseItem) {
                    $q->where('course_id', $courseItem->id);
                    $q->whereType('course');
                }])->get();

                // Only add to groupedData if students exist
                if ($students->isNotEmpty()) {
                    $groupedData[] = [
                        'course' => $courseItem,
                        'students' => $students
                    ];
                }
            }
        }

        $data = [
            'title' => 'Cetak Presensi Kelas Ajar',
            'studyYear' => $studyYearObj,
            'course' => $isMultiple ? null : Course::whereIn('class_group_id', $decodedClassGroupIds)
                ->where('study_year_id', hashId($studyYear, 'decode')[0])
                ->where('semester', $semester)
                ->whereIn('id', $decodedCourseIds)
                ->with('subject', 'classGroup.degree')
                ->first(),
            'students' => $isMultiple ? collect() : Student::whereHas('studentClass', function ($q) use ($studyYear, $decodedClassGroupIds) {
                $q->whereIn('class_group_id', $decodedClassGroupIds);
                $q->where('study_year_id', Hashids::decode($studyYear)[0]);
            })->with(['attendance' => function ($q) use ($decodedCourseIds) {
                $q->whereIn('course_id', $decodedCourseIds);
                $q->whereType('course');
            }])->get(),
            'isMultiple' => $isMultiple,
            'groupedData' => $groupedData
        ];

        // Check if there's any data to export
        $hasData = false;
        if ($isMultiple) {
            $hasData = ! empty($groupedData) && collect($groupedData)->some(function ($group) {
                return $group['students']->isNotEmpty();
            });
        } else {
            $hasData = $data['students']->isNotEmpty();
        }

        if (! $hasData) {
            abort(404, 'Tidak ada data untuk dicetak');
        }

        $customPaper = array(0, 0, 612.283, 790.866);
        $pdf = Pdf::loadview('class_attendance.print-pdf', $data)->setPaper($customPaper, 'landscape');
        return $pdf->stream();
    }

    public function printExcel($classGroup, $course, $year, $semester)
    {
        $decodedYear = Hashids::decode($year);
        $studyYear = ! empty($decodedYear) ? StudyYear::find($decodedYear[0]) : null;

        if (! $studyYear) {
            abort(404, 'Tahun ajaran tidak ditemukan');
        }

        $classGroupIds = explode(',', $classGroup);

        // Handle nested comma-separated course IDs
        $courseIds = [];
        foreach (explode(',', $course) as $courseId) {
            if (strpos($courseId, ',') !== false) {
                $courseIds = array_merge($courseIds, explode(',', $courseId));
            } else {
                $courseIds[] = $courseId;
            }
        }

        // Validate decoded IDs
        $decodedClassGroupIds = array_map(function ($id) {
            $decoded = hashId($id, 'decode');
            return ! empty($decoded) ? $decoded[0] : null;
        }, $classGroupIds);
        $decodedClassGroupIds = array_filter($decodedClassGroupIds);

        $decodedCourseIds = array_map(function ($id) {
            $decoded = hashId($id, 'decode');
            return ! empty($decoded) ? $decoded[0] : null;
        }, $courseIds);
        $decodedCourseIds = array_filter($decodedCourseIds);

        if (empty($decodedClassGroupIds) || empty($decodedCourseIds)) {
            abort(404, 'Data kelas atau pelajaran tidak valid');
        }

        // Check if students exist
        $hasStudents = Student::whereHas('studentClass', function ($q) use ($year, $decodedClassGroupIds) {
            $q->whereIn('class_group_id', $decodedClassGroupIds);
            $q->where('study_year_id', Hashids::decode($year)[0]);
        })->exists();

        if (! $hasStudents) {
            abort(404, 'Tidak ada data siswa untuk dicetak');
        }

        $isMultiple = count($classGroupIds) > 1 || count($courseIds) > 1;

        if ($isMultiple) {
            $filename = 'Presensi Kelas Ajar Tahun Ajaran '.$studyYear->year.'-'.($studyYear->year + 1).' Semester '.($semester == 1 ? 'Ganjil' : 'Genap').'.xlsx';
        } else {
            $decodedClassGroup = hashId($classGroup, 'decode');
            $decodedCourse = hashId($courseIds[0], 'decode');
            $decodedYearId = hashId($year, 'decode');

            if (empty($decodedClassGroup) || empty($decodedCourse) || empty($decodedYearId)) {
                abort(404);
            }

            $classRoom = Course::where(['class_group_id' => $decodedClassGroup[0], 'study_year_id' => $decodedYearId[0], 'semester' => $semester, 'id' => $decodedCourse[0]])->with('subject')->first();
            $filename = 'Presensi Kelas Ajar ('.$classRoom->classGroup->degree->degree.')  '.$classRoom->classGroup->name.' Tahun Ajaran '.$studyYear->year.'-'.($studyYear->year + 1).' Semester '.($semester == 1 ? 'Ganjil' : 'Genap').'.xlsx';
        }

        return Excel::download(new AdminClassAttendanceExport($classGroup, $course, $year, $semester), $filename);
    }
}
