<?php

namespace App\Http\Controllers\Classroom\ClassAttendance;

use App\Exports\Classroom\ClassAttendanceExport;
use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentClass;
use App\Models\StudyYear;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use Excel;

class ClassAttendanceController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Absensi Kelas',
            'mods' => 'class_attendance',
            'studyYears' => StudyYear::get(),
        ];

        return view($this->defaultLayout('classroom.class_attendance.index'), $data);
    }

    public function getData($classroom, $year, $month)
    {
        if (\Request::ajax()) {
            $classRoom = getClassroomInfo();
            $data = [
                'studyYear' => StudyYear::find(Hashids::decode($year)[0]),
                'month' => $month,
                'students' => Student::whereHas('studentClass', function ($q) use ($year, $classRoom) {
                    $q->where(['class_group_id' => $classRoom->class_group_id, 'study_year_id' => Hashids::decode($year)[0]]);
                })->with(['attendance' => function ($q) use ($month) {
                    $q->whereMonth('date', $month);
                }])->get()
            ];

            return view('classroom.class_attendance.view-present', $data);
        } else {
            abort(403);
        }
    }

    public function getDataByName($classroom, $year, $month, $filter = '')
    {
        if (\Request::ajax()) {
            $classRoom = getClassroomInfo();
            $data = [
                'studyYear' => StudyYear::find(Hashids::decode($year)[0]),
                'month' => $month,
                'students' => Student::whereHas('studentClass', function ($q) use ($year, $classRoom) {
                    $q->where(['class_group_id' => $classRoom->class_group_id, 'study_year_id' => Hashids::decode($year)[0]]);
                })->with(['attendance' => function ($q) use ($month) {
                    $q->whereMonth('date', $month);
                }])->where(function ($q) use ($filter) {
                    $q->where('name', 'like', '%' . $filter . '%')
                        ->orWhere('identity_number', 'like', '%' . $filter . '%');
                })->get()
            ];

            return view('classroom.class_attendance.view-present', $data);
        } else {
            abort(403);
        }
    }

    public function printExcel($classroom, $year, $month)
    {
        $classRoom = getClassroomInfo();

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
        $studyYear = StudyYear::find(Hashids::decode($year)[0]);

        $filename = 'Presensi Kelas (' . $classRoom->classGroup->degree->degree . ')  ' . $classRoom->classGroup->name . ' Tahun Ajaran ' . $studyYear->year . '-' . ($studyYear->year + 1) . ' Bulan ' . $monthArray[$month] . '.xlsx';
        return Excel::download(new ClassAttendanceExport($studyYear->hashid, $month), $filename);
    }

    public function printExcelByName($classroom, $year, $month, $filter)
    {
        $classRoom = getClassroomInfo();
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
        $studyYear = StudyYear::find(Hashids::decode($year)[0]);

        $filename = 'Presensi Kelas (' . $classRoom->classGroup->degree->degree . ')  ' . $classRoom->classGroup->name . ' Tahun Ajaran ' . $studyYear->year . '-' . ($studyYear->year + 1) . ' Bulan ' . $monthArray[$month] . '.xlsx';
        return Excel::download(new ClassAttendanceExport($studyYear->hashid, $month, $filter), $filename);
    }
}
