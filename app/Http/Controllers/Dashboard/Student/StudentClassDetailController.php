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
            'course' => $course,
        ];

        return view($this->defaultLayout('dashboard.student.class_detail.index'), $data);
    }

    public function getDataAssignmentKnowledge(Course $course)
    {
        return DataTables::of($course->assignment()->whereType('knowledge')->get())
            ->addColumn('hashid', function ($data) {
                return hashId($data->id);
            })
            ->addColumn('status', function ($data) {
                return $data->knowledge_assessment->count() > 0 ? 'Sudah Dikerjakan' : 'Belum Dikerjakan';
            })
            ->addColumn('attachment', function ($data) {
                if ($data->knowledge_assessment->count() > 0) {
                    return 'download';
                } else {
                    if (checkDateDiff($data->end_time)) {
                        return 'upload';
                    } else {
                        if ($data->allow_late_collection) {
                            return 'upload';
                        }
                    }
                }
            })
            ->addColumn('urlDownloadAssignment', function ($data) {
                if ($data->knowledge_assessment->count() > 0) {
                    return route('students.knowledge-assignment.download-tugas', $data->knowledge_assessment[0]->attachment);
                } else {
                    return '';
                }
            })
            ->addColumn('urlUpload', function ($data) {
                return route('students.knowledge-assignment.upload');
            })
            ->addColumn('time', function ($data) {
                return Carbon::parse($data->start_time)->locale('id')->isoFormat('LLLL') . ' Sampai ' . Carbon::parse($data->end_time)->locale('id')->isoFormat('LLLL');
            })
            ->make();
    }

    public function getDataAssignmentSkill(Course $course)
    {
        return DataTables::of($course->assignment()->whereType('skill')->get())
            ->addColumn('hashid', function ($data) {
                return hashId($data->id);
            })
            ->addColumn('status', function ($data) {
                return $data->skill_assessment->count() > 0 ? 'Sudah Dikerjakan' : 'Belum Dikerjakan';
            })
            ->addColumn('attachment', function ($data) {
                if ($data->skill_assessment->count() > 0) {
                    return 'download';
                } else {
                    if (checkDateDiff($data->end_time)) {
                        return 'upload';
                    } else {
                        if ($data->allow_late_collection) {
                            return 'upload';
                        }
                    }
                }
            })
            ->addColumn('urlDownloadAssignment', function ($data) {
                if ($data->skill_assessment->count() > 0) {
                    return route('students.skill-assignment.download-tugas', $data->skill_assessment[0]->attachment);
                } else {
                    return '';
                }
            })
            ->addColumn('urlUpload', function ($data) {
                return route('students.skill-assignment.upload');
            })
            ->addColumn('time', function ($data) {
                return Carbon::parse($data->start_time)->locale('id')->isoFormat('LLLL') . ' Sampai ' . Carbon::parse($data->end_time)->locale('id')->isoFormat('LLLL');
            })
            ->make();
    }
}
