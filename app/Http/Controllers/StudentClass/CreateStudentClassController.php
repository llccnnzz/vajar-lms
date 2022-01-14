<?php

namespace App\Http\Controllers\StudentClass;

use App\Http\Controllers\Controller;
use App\Models\ClassGroup;
use App\Models\StudentClass;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\Facades\DataTables;

class CreateStudentClassController extends Controller
{
    public function index(ClassGroup $classGroup)
    {
        $data = [
            'title' => 'Siswa Kelas ' . $classGroup->degree->degree . ' ' . $classGroup->name,
            'mods' => 'add_student_to_class',
            'action' => route('student-classes.store'),
            'classGroup' => $classGroup
        ];

        return view($this->defaultLayout('student_class.students'), $data);
    }

    public function getData(ClassGroup $classGroup)
    {
        return DataTables::of(StudentClass::with(['student', 'shift'])->where(['class_group_id' => $classGroup->id, 'study_year_id' => \getStudyYear()->id])->orderBy('created_at', 'DESC')->get())
            ->addColumn('identity_number', function ($data) {
                return $data->student->identity_number;
            })
            ->addColumn('picture', function ($data) {
                return $data->student->picture;
            })
            ->addColumn('name', function ($data) {
                return $data->student->name;
            })
            ->addColumn('gender', function ($data) {
                return $data->student->gender;
            })
            ->addColumn('email', function ($data) {
                return $data->student->email;
            })
            ->addColumn('phone', function ($data) {
                return $data->student->phone_number;
            })
            ->addColumn('status', function ($data) {
                return $data->student->status;
            })
            ->addColumn('shift', function ($data) {
                return $data->shift->where('status', true)->first();
            })
            ->addColumn('hashid', function ($data) {
                return Hashids::encode($data->id);
            })->make();
    }
}
