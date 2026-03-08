<?php

namespace App\Http\Controllers\SchoolPresent;

use App\Exports\SchoolPresentExport;
use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\Student;
use App\Models\StudyYear;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Vinkla\Hashids\Facades\Hashids;

class SchoolPresentController extends Controller
{

    public function index()
    {
        $data = [
            'title' => 'Presensi Sekolah',
            'mods' => 'school_present',
            'studyYear' => StudyYear::all(),
            'classGroup' => ClassGroup::withActiveMajor()->get()
        ];

        return view($this->defaultLayout('school-present.index'), $data);
    }

    public function getData($year, $month, $classGroup)
    {
        if (\Request::ajax()) {
            // Validate parameters - return empty view instead of error
            if (empty($year) || empty($month) || empty($classGroup)) {
                return view('school-present.view-present', [
                    'studyYear' => new \stdClass(),
                    'month' => null,
                    'months' => [],
                    'classGroup' => null,
                    'students' => collect(),
                    'isMultiple' => false,
                    'groupedData' => []
                ]);
            }

            // Decode and validate year
            $decodedYear = Hashids::decode($year);
            if (empty($decodedYear)) {
                return view('school-present.view-present', [
                    'studyYear' => new \stdClass(),
                    'month' => null,
                    'months' => [],
                    'classGroup' => null,
                    'students' => collect(),
                    'isMultiple' => false,
                    'groupedData' => []
                ]);
            }
            $yearId = $decodedYear[0];

            // Handle multiple months
            $months = explode(',', $month);
            $isMultipleMonths = count($months) > 1;

            // Handle multiple class groups
            $classGroupIds = explode(',', $classGroup);
            $decodedClassGroupIds = array_map(function ($id) {
                $decoded = Hashids::decode($id);
                return ! empty($decoded) ? $decoded[0] : null;
            }, $classGroupIds);
            // Filter out null values
            $decodedClassGroupIds = array_filter($decodedClassGroupIds);

            if (empty($decodedClassGroupIds)) {
                return view('school-present.view-present', [
                    'studyYear' => new \stdClass(),
                    'month' => null,
                    'months' => [],
                    'classGroup' => null,
                    'students' => collect(),
                    'isMultiple' => false,
                    'groupedData' => []
                ]);
            }

            $isMultipleClasses = count($classGroupIds) > 1;

            $studyYear = StudyYear::find($yearId);
            if (! $studyYear) {
                return view('school-present.view-present', [
                    'studyYear' => new \stdClass(),
                    'month' => null,
                    'months' => [],
                    'classGroup' => null,
                    'students' => collect(),
                    'isMultiple' => false,
                    'groupedData' => []
                ]);
            }

            $isMultiple = $isMultipleClasses || $isMultipleMonths;

            // If multiple, prepare grouped data
            $groupedData = [];
            if ($isMultiple) {
                foreach ($decodedClassGroupIds as $classGroupId) {
                    foreach ($months as $monthValue) {
                        $classGroupObj = ClassGroup::with('degree')->find($classGroupId);
                        $students = Student::whereHas('studentClass', function ($q) use ($yearId, $classGroupId) {
                            $q->where('class_group_id', $classGroupId);
                            $q->where('study_year_id', $yearId);
                        })->with(['attendance' => function ($q) use ($monthValue) {
                            $q->where(DB::raw('EXTRACT(MONTH FROM date)'), $monthValue);
                            $q->where('type', 'school');
                        }])->get();

                        $groupedData[] = [
                            'classGroup' => $classGroupObj,
                            'month' => $monthValue,
                            'students' => $students
                        ];
                    }
                }
            }

            $data = [
                'studyYear' => $studyYear,
                'month' => $months[0],
                'months' => $months,
                'classGroup' => $isMultiple ? null : ClassGroup::with('degree')->find($decodedClassGroupIds[0]),
                'students' => $isMultiple ? collect() : Student::whereHas('studentClass', function ($q) use ($yearId, $decodedClassGroupIds) {
                    $q->whereIn('class_group_id', $decodedClassGroupIds);
                    $q->where('study_year_id', $yearId);
                })->with(['attendance' => function ($q) use ($months) {
                    $q->whereIn(DB::raw('EXTRACT(MONTH FROM date)'), $months);
                    $q->where('type', 'school');
                }])->get(),
                'isMultiple' => $isMultiple,
                'groupedData' => $groupedData
            ];

            return view('school-present.view-present', $data);
        } else {
            abort(403);
        }
    }

    public function printPdf($year, $month, $classGroup)
    {
        // Decode and validate year
        $decodedYear = Hashids::decode($year);
        if (empty($decodedYear)) {
            abort(400, 'Tahun Ajaran tidak valid');
        }
        $yearId = $decodedYear[0];

        // Handle multiple months
        $months = explode(',', $month);
        $isMultipleMonths = count($months) > 1;

        // Handle multiple class groups
        $classGroupIds = explode(',', $classGroup);
        $decodedClassGroupIds = array_map(function ($id) {
            $decoded = Hashids::decode($id);
            return ! empty($decoded) ? $decoded[0] : null;
        }, $classGroupIds);
        $decodedClassGroupIds = array_filter($decodedClassGroupIds);
        $isMultipleClasses = count($classGroupIds) > 1;

        $studyYear = StudyYear::find($yearId);
        $isMultiple = $isMultipleClasses || $isMultipleMonths;

        // If multiple, prepare grouped data
        $groupedData = [];
        if ($isMultiple) {
            foreach ($decodedClassGroupIds as $classGroupId) {
                foreach ($months as $monthValue) {
                    $classGroupObj = ClassGroup::with('degree')->find($classGroupId);
                    $students = Student::whereHas('studentClass', function ($q) use ($yearId, $classGroupId) {
                        $q->where('class_group_id', $classGroupId);
                        $q->where('study_year_id', $yearId);
                    })->with(['attendance' => function ($q) use ($monthValue) {
                        $q->where(DB::raw('EXTRACT(MONTH FROM date)'), $monthValue);
                        $q->where('type', 'school');
                    }])->get();

                    // Only add to groupedData if students exist
                    if ($students->isNotEmpty()) {
                        $groupedData[] = [
                            'classGroup' => $classGroupObj,
                            'month' => $monthValue,
                            'students' => $students
                        ];
                    }
                }
            }
        }

        $data = [
            'title' => 'Cetak Presensi Sekolah',
            'students' => $isMultiple ? collect() : Student::whereHas('studentClass', function ($q) use ($yearId, $decodedClassGroupIds) {
                $q->whereIn('class_group_id', $decodedClassGroupIds);
                $q->where('study_year_id', $yearId);
            })->with(['attendance' => function ($q) use ($months) {
                $q->whereIn(DB::raw('EXTRACT(MONTH FROM date)'), $months);
                $q->where('type', 'school');
            }])->get(),
            'studyYear' => $studyYear,
            'classGroup' => $isMultiple ? null : ClassGroup::with('degree')->find($decodedClassGroupIds[0]),
            'month' => $months[0],
            'months' => $months,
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
        $pdf = Pdf::loadview('school-present.print-pdf', $data)->setPaper($customPaper, 'landscape');
        return $pdf->stream();
    }

    public function printExcel($year, $month, $classGroup)
    {
        // Decode and validate year
        $decodedYear = Hashids::decode($year);
        if (empty($decodedYear)) {
            abort(400, 'Tahun Ajaran tidak valid');
        }
        $yearId = $decodedYear[0];

        $monthArray = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        $studyYear = StudyYear::find($yearId);
        $months = explode(',', $month);
        $classGroupIds = explode(',', $classGroup);
        $isMultipleMonths = count($months) > 1;
        $isMultipleClasses = count($classGroupIds) > 1;

        // Validate that we have data before generating Excel
        $decodedClassGroupIds = array_map(function ($id) {
            $decoded = Hashids::decode($id);
            return ! empty($decoded) ? $decoded[0] : null;
        }, $classGroupIds);
        $decodedClassGroupIds = array_filter($decodedClassGroupIds);

        if (empty($decodedClassGroupIds)) {
            abort(404, 'Tidak ada data untuk dicetak');
        }

        // Check if students exist
        $hasStudents = Student::whereHas('studentClass', function ($q) use ($yearId, $decodedClassGroupIds) {
            $q->whereIn('class_group_id', $decodedClassGroupIds);
            $q->where('study_year_id', $yearId);
        })->exists();

        if (! $hasStudents) {
            abort(404, 'Tidak ada data siswa untuk dicetak');
        }

        if ($isMultipleMonths || $isMultipleClasses) {
            $filename = 'Presensi Sekolah Tahun Ajaran '.$studyYear->year.'-'.($studyYear->year + 1).'.xlsx';
        } else {
            $classGroupModel = ClassGroup::find(Hashids::decode($classGroup)[0]);
            $filename = 'Presensi Sekolah Kelas ('.$classGroupModel->degree->degree.')  '.$classGroupModel->name.' Tahun Ajaran '.$studyYear->year.'-'.($studyYear->year + 1).' Bulan '.$monthArray[$month].'.xlsx';
        }

        return Excel::download(new SchoolPresentExport($studyYear->hashid, $month, $classGroup), $filename);
    }
}
