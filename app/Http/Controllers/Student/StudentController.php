<?php

namespace App\Http\Controllers\Student;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use App\Models\Major;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Vinkla\Hashids\Facades\Hashids;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Siswa',
            'mods' => 'student',
        ];

        return view(
            $this->defaultLayout,
            $data
        );
    }

    public function getData()
    {
        return DataTables::of(Student::query())->make();
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Siswa',
            'mods' => 'student',
            'action' => route('student.store'),
            'majors' => Major::all()
        ];

        return view($this->defaultLayout('student.form'), $data);
    }

    public function store(StudentRequest $request)
    {
        try {
            if ($request->hasFile('file')) {
                $path = public_path('assets/images/students');
                $file = $request->file('file');
                $filename = 'users_' . rand(0, 999999999);
                $filename .= '_' . rand(0, 9999999999) . '.' . $file->getClientOriginalExtension();
                $file->move($path, $filename);
            } else {
                $filename = 'default.png';
            }

            $request->merge(['uid' => Str::random(30), 'major_id' => Hashids::decode($request->major_id)[0], 'picture' => $filename]);
            $major = Student::create($request->only('major_id', 'uid', 'identity_number', 'name', 'gender', 'birthplace', 'birthdate', 'email', 'phone_number', 'parent_phone_number', 'picture', 'address'));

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

    public function show(Student $Student)
    {
        try {
            return response()->json([
                'data' => $Student
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Student $Student)
    {
        try {
            $Student->update(
                [
                    'status' => !$Student->status
                ]
            );
            return response()->json(
                [
                    'message' => 'Data telah diupdate'
                ]
            );
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function destroy(Student $Student)
    {
        try {
            $Student->delete();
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
            Student::destroy($id);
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
