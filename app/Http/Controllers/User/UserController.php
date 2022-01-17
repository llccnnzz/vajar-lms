<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Spatie\Permission\Models\Role;
use DataTables;
use Vinkla\Hashids\Facades\Hashids;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [
            'title' => 'User',
            'mods' => 'user'
        ];

        return view($this->defaultLayout, $data);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getData()
    {
        return DataTables::of(User::whereHas('roles', function ($q) {
            $q->where('name', '!=', 'Developer');
        })->with('roles')->orderBy('created_at', 'DESC')->get())
        ->addColumn('role_name', function ($data) {
            return $data->roles->first()->name;
        })->addColumn('hashid', function ($data) {
            return Hashids::encode($data->id);
        })->make();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah User',
            'mods' => 'user',
            'action' => route('users.store'),
            'roles' => Role::where('name', '!=', 'Developer')->get(),
            'students' => Student::all(),
            'teachers' => Teacher::all()
        ];

        return view($this->defaultLayout('user.form'), $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        try {
            $request->merge(['password' => Hash::make($request->password)]);
            $user = User::create($request->only('name', 'email', 'username', 'password'));
            $user->assignRole($request->role);

            return response()->json([
                'message' => 'Data telah ditambahkan'
            ]);
        } catch(Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        $data = [
            'title' => 'Edit User',
            'mods' => 'user',
            'action' => route('users.update', $user->hashid),
            'roles' => Role::where('name', '!=', 'Developer')->get(),
            'students' => Student::all(),
            'teachers' => Teacher::all(),
            'value' => $user
        ];

        return view($this->defaultLayout('user.form'), $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UserRequest $request, User $user)
    {
        try {
            $user->update($request->only('name', 'email', 'username', 'is_active'));
            $user->syncRoles($request->role);

            return response()->json([
                'message' => 'Data telah diupdate'
            ]);
        } catch(Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        try {
            $user->delete();

            return response()->json([
                'message' => 'Data telah dihapus'
            ]);
        } catch(Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function updateStatus(User $user)
    {
        try {
            $user->update([
                'is_active' => !$user->is_active
            ]);

            return response()->json([
                'message' => 'Data telah diupdate'
            ]);
        } catch(Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function multipleDelete(Request $request)
    {
        return dd($request->hashid);
    }
}
