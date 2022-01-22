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

    public function store(TeacherRequest $request)
    {
        try {
            $major = Teacher::create($request->only('name', 'short_name'));
            return response()->json([
                'message' => 'Data telah ditambahkan'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Teacher $teacher)
    {
        try {
            return response()->json([
                'data' => $teacher
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getMessage()
            ], 500);
        }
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

    public function destroy(Teacher $teacher)
    {
        try {
            $teacher->delete();
            return response()->json([
                'message' => 'Data telah dihapus'
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() == '23000') {
                return response()->json([
                    'message' => 'Data tidak dapat dihapus karena sudah digunakan'
                ], 500);
            } else {
                return response()->json([
                    'message' => $e->getMessage(),
                    'trace' => $e->getTrace()
                ]);
            }
        }
    }
    public function multipleDelete(Request $request)
    {
        try {
            $id = [];
            foreach ($request->hashid as $hashid) {
                array_push($id, Hashids::decode($hashid));
            }
            Teacher::destroy($id);
            return response()->json([
                'message' => 'Data telah dihapus'
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() == '23000') {
                return response()->json([
                    'message' => 'Data tidak dapat dihapus karena sudah digunakan'
                ], 500);
            } else {
                return response()->json([
                    'message' => $e->getMessage(),
                    'trace' => $e->getTrace()
                ]);
            }
        }
    }
}
