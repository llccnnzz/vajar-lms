<?php

namespace App\Http\Controllers\Dashboard\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use DateTime;
use DateTimeZone;
use Illuminate\Http\Request;
use DataTables;
use Illuminate\Support\Carbon;

class StudentClassDetailController extends Controller
{
    public function index(Course $course)
    {
        $data = [
            'title' => 'Detail Kelas',
            'mods' => 'student_dashboard_class_detail',
            'course' => $course
        ];

        return view($this->defaultLayout('dashboard.student.class_detail.index'), $data);
    }

    public function getDataAssignmentKnowledge(Course $course)
    {
        return DataTables::of($course->assignment()->whereType('knowledge')->get())
            ->addColumn('time', function ($data) {
                // $dateStart = new DateTime("@", $data->start_time);
                // $dateStart->setTimezone(new DateTimeZone('Asia/Jakarta'));
                // $dateEnd = new DateTime("@", $data->end_time);
                // $dateEnd->setTimezone(new DateTimeZone('Asia/Jakarta'));
                return Carbon::parse($data->start_time)->locale('id')->isoFormat('LLLL') . ' Sampai ' . Carbon::parse($data->end_time)->locale('id')->isoFormat('LLLL');
            })
            ->make();
    }

    public function getDataAssignmentSkill(Course $course)
    {
        return DataTables::of($course->assignment()->whereType('skill')->get())
            ->addColumn('time', function ($data) {
                return Carbon::parse($data->start_time)->locale('id')->isoFormat('LLLL') . ' Sampai ' . Carbon::parse($data->end_time)->locale('id')->isoFormat('LLLL');
            })
            ->make();
    }
}
