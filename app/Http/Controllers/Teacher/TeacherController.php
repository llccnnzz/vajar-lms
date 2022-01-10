<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Vinkla\Hashids\Facades\Hashids;
use App\Http\Controllers\Controller;

class TeacherController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Guru',
            'mods' => 'teacher',
            'action' => route('teacher.store')
        ];

        return view(
            $this->defaultLayout, $data
        );
    }
    public function getData()
    {
        return DataTables::of(Teacher::orderBy('created_at', 'DESC')->get())
                            ->addColumn('hashid', function ($data) {
                                return Hashids::encode($data->id);
                            })->make();
    }
}
