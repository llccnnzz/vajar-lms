<?php

namespace App\Http\Controllers\Teacher;

use App\Models\Teacher;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Vinkla\Hashids\Facades\Hashids;
use App\Http\Controllers\Controller;
use App\Http\Requests\TeacherRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Hash;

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
            $data['pictureName'] = $request->file('picture')->getClientOriginalName();
            $data['picturePath'] = $request->file('picture')->store('public/assets/images/teacher');

            $data['setTeacher'] = array(
                'identity_number'   => $request->identity_number,
                'name'              => $request->name,
                'gender'            => $request->gender,
                'phone_number'      => $request->phone_number,
                'email'             => $request->email,
                'birthplace'        => $request->birthplace,
                'birthdate'         => $request->birthdate,
                'address'           => $request->address,
                'year_of_entry'     => $request->year_of_entry,
                'last_education'    => $request->last_education,
                'status'            => $request->status,
                'picture'           => $data['pictureName'],
            );

            $major = Teacher::create($data['setTeacher']);
            
            $data['setUsername'] = explode(' ', $request->name);
            $data['setUser'] = array(
                'userable_type' => 'App\Models\Teacher',
                'userable_id'   => $major->id,
                'picture'       => $data['pictureName'],
                'name'          => $request->name,
                'email'         => $request->email,
                'username'      => $data['setUsername'][0],
                'password'      => Hash::make('password'),
                'is_active'     => $request->status,
            );
            User::create($data['setUser']);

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
