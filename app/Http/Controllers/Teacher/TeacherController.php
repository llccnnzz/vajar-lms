<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Vinkla\Hashids\Facades\Hashids;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;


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

    public function updateStatus(Teacher $teacher)
    {
        try {
            $teacher->update(
                [
                'status' => !$teacher->status
                ]
            );
            return response()->json(
                [
                'message' => 'Data telah diupdate'
                ]
            );
        } catch(Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }
}
