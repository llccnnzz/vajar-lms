<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\Course;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    public function index()
    {
        $data = [
            'title' => getMenuLabel('users'),
            'mods' => 'user'
        ];

        return view($this->defaultLayout, $data);
    }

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

    public function create()
    {
        $data = [
            'title' => 'Tambah ' . getMenuLabel('users'),
            'mods' => 'user',
            'action' => route('users.store'),
            'roles' => Role::where('name', 'Administrator')->get(),
        ];

        return view($this->defaultLayout('user.form'), $data);
    }

    public function store(UserRequest $request)
    {
        try {
            // Only allow Administrator role creation from this endpoint
            if ($request->role !== 'Administrator') {
                return response()->json([
                    'message' => 'Hanya dapat membuat user dengan role Administrator'
                ], 403);
            }

            $userable_type = null;
            $userable_id = null;

            if ($request->hasFile('file')) {
                $path = public_path('storages/assets/images/users');
                $file = $request->file('file');
                $filename = 'users_'.rand(0, 999999999);
                $filename .= '_'.rand(0, 9999999999).'.'.$file->getClientOriginalExtension();
                $file->move($path, $filename);
            } else {
                $filename = 'default.png';
            }

            $request->merge(['password' => Hash::make($request->password), 'userable_type' => $userable_type, 'userable_id' => $userable_id, 'picture' => $filename]);
            $user = User::create($request->only('userable_type', 'userable_id', 'picture', 'name', 'email', 'username', 'password'));
            $user->assignRole($request->role);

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

    public function show($id)
    {
        //
    }

    public function edit(User $user)
    {
        // Prevent editing users with Siswa or Guru roles
        $userRole = $user->roles->first()?->name;
        if (in_array($userRole, ['Siswa', 'Guru'])) {
            return response()->json([
                'message' => 'User dengan role Siswa atau Guru tidak dapat diedit dari halaman ini'
            ], 403);
        }

        $data = [
            'title' => 'Edit ' . getMenuLabel('users'),
            'mods' => 'user',
            'action' => route('users.update', $user->hashid),
            'roles' => Role::where('name', '!=', 'Developer')->get(),
            'students' => Student::all(),
            'teachers' => Teacher::all(),
            'value' => $user
        ];

        return view($this->defaultLayout('user.form'), $data);
    }

    public function update(UserRequest $request, User $user)
    {
        try {
            // Prevent updating users with Siswa or Guru roles
            $userRole = $user->roles->first()?->name;
            if (in_array($userRole, ['Siswa', 'Guru'])) {
                return response()->json([
                    'message' => 'User dengan role Siswa atau Guru tidak dapat diedit dari halaman ini'
                ], 403);
            }

            // Only update name, email, username, and is_active
            // Role, userable_type, userable_id, and picture cannot be changed in edit mode
            $user->update($request->only('name', 'email', 'username', 'is_active'));

            return response()->json([
                'message' => 'Data telah diupdate'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function destroy(User $user)
    {
        try {
            // Prevent deleting users with Siswa or Guru roles
            $userRole = $user->roles->first()?->name;
            if (in_array($userRole, ['Siswa', 'Guru'])) {
                return response()->json([
                    'message' => 'User dengan role Siswa atau Guru tidak dapat dihapus dari halaman ini'
                ], 403);
            }

            $path = public_path('storages/assets/images/users');
            if (file_exists($path.'/'.$user->picture) && $user->picture != 'default.png') {
                File::delete($path.'/'.$user->picture);
            }
            $user->delete();

            return response()->json([
                'message' => 'Data telah dihapus'
            ]);
        } catch (Exception $e) {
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

    public function updateStatus(User $user)
    {
        try {
            // Prevent updating status for users with Siswa or Guru roles
            $userRole = $user->roles->first()?->name;
            if (in_array($userRole, ['Siswa', 'Guru'])) {
                return response()->json([
                    'message' => 'Status user dengan role Siswa atau Guru tidak dapat diubah dari halaman ini'
                ], 403);
            }

            $newStatus = !$user->is_active;

            $user->update([
                'is_active' => $newStatus
            ]);

            // Cascade status update to related Teacher or Student
            if ($user->userable_type === Teacher::class && $user->userable_id) {
                Teacher::where('id', $user->userable_id)->update(['status' => $newStatus]);

                // Also cascade to related courses
                $courseStatus = $newStatus ? 'open' : 'close';
                Course::where('teacher_id', $user->userable_id)->update(['status' => $courseStatus]);
            } elseif ($user->userable_type === Student::class && $user->userable_id) {
                Student::where('id', $user->userable_id)->update(['status' => $newStatus]);
            }

            return response()->json([
                'message' => 'Data telah diupdate'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function multipleDelete(Request $request)
    {
        try {
            $id = [];
            foreach ($request->hashid as $hashid) {
                array_push($id, Hashids::decode($hashid));
            }

            // Check if any of the selected users have Siswa or Guru roles
            $usersToDelete = User::whereIn('id', $id)->with('roles')->get();
            foreach ($usersToDelete as $u) {
                $userRole = $u->roles->first()?->name;
                if (in_array($userRole, ['Siswa', 'Guru'])) {
                    return response()->json([
                        'message' => 'User dengan role Siswa atau Guru tidak dapat dihapus dari halaman ini'
                    ], 403);
                }
            }

            $user = User::whereIn('id', $id);
            foreach ($user as $u) {
                if (file_exists(public_path('storages/assets/images/users/'.$u->picture)) && $u->picture != 'default.png') {
                    File::delete(public_path('storages/assets/images/users/'.$u->picture));
                }
            }
            User::destroy($id);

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

    public function updatePassword(User $user)
    {
        $loginUser = getInfoLogin();

        if ($loginUser && $loginUser->hasRole('Guru')) {
            $action = route('teachers.postUpdatePassword', Hashids::encode($user->id));
        } elseif ($loginUser && $loginUser->hasRole('Siswa')) {
            $action = route('students.postUpdatePassword', Hashids::encode($user->id));
        } else {
            $action = route('users.postUpdatePassword', Hashids::encode($user->id));
        }

        $data = [
            'title' => 'Update Password',
            'action' => $action,
        ];

        return view($this->defaultLayout('user.update-password'), $data);
    }

    public function postUpdatePassword(User $user, Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required',
            'confirm_new_password' => 'required|required_with:new_password|same:new_password'
        ]);

        try {
            if (Hash::check($request->old_password, $user->password)) {
                $user->update([
                    'password' => Hash::make($request->new_password)
                ]);

                return response()->json([
                    'message' => 'Data telah diupdate'
                ]);
            } else {
                return response()->json([
                    'message' => 'Password lama tidak sesuai'
                ], 500);
            }
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }
}
