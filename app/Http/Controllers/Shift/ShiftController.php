<?php

namespace App\Http\Controllers\Shift;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShiftRequest;
use App\Models\Shift;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class ShiftController extends Controller
{

    public function index()
    {
        $data = [
            'title' => getMenuLabel('shift'),
            'mods' => 'shift',
        ];

        return view($this->defaultLayout, $data);
    }

    public function getData()
    {
        return DataTables::of(Shift::query())->make();
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah ' . getMenuLabel('shift'),
            'mods' => 'shift',
            'action' => route('shift.store')
        ];

        return view($this->defaultLayout('shift.form'), $data);
    }

    public function store(ShiftRequest $request)
    {
        try {

            // Validasi: Mulai masuk < waktu mulai masuk < terakhir masuk < mulai keluar < waktu mulai keluar < terakhir keluar

            if ($request->start_entry >= $request->start_time_entry) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => [
                        'start_entry' => [
                            'Mulai masuk harus lebih kecil dari waktu mulai masuk'
                        ]
                    ]
                ], 422);
            }

            if ($request->start_time_entry >= $request->last_time_entry) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => [
                        'start_time_entry' => [
                            'Waktu mulai masuk harus lebih kecil dari terakhir masuk'
                        ]
                    ]
                ], 422);
            }

            if ($request->last_time_entry >= $request->start_exit) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => [
                        'last_time_entry' => [
                            'Terakhir masuk harus lebih kecil dari mulai keluar'
                        ]
                    ]
                ], 422);
            }

            if ($request->start_exit >= $request->start_time_exit) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => [
                        'start_exit' => [
                            'Mulai keluar harus lebih kecil dari waktu mulai keluar'
                        ]
                    ]
                ], 422);
            }

            if ($request->start_time_exit >= $request->last_time_exit) {
                return response()->json([
                    'message' => 'The given data was invalid.',
                    'errors' => [
                        'start_time_exit' => [
                            'Waktu mulai keluar harus lebih kecil dari terakhir keluar'
                        ]
                    ]
                ], 422);
            }

            Shift::create($request->only(['name', 'start_entry', 'start_time_entry', 'last_time_entry', 'start_exit', 'start_time_exit', 'last_time_exit']));

            return response()->json([
                'message' => 'Data telah ditambahkan'
            ]);
        } catch(Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }

    public function edit(Shift $shift)
    {
        $data = [
            'title' => 'Edit ' . getMenuLabel('shift'),
            'mods' => 'shift',
            'values' => $shift,
            'action' => route('shift.update', $shift->hashid)
        ];

        return view($this->defaultLayout('shift.form'), $data);
    }

    public function update(Shift $shift, ShiftRequest $request)
    {
        try {
            $shift->update($request->only(['name', 'start_entry', 'start_time_entry', 'last_time_entry', 'start_exit', 'start_time_exit', 'last_time_exit', 'status']));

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

    public function destroy(Shift $shift)
    {
        try {
            $shift->delete();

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
            Shift::destroy($id);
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
                ], 500);
            }
        }
    }

    public function updateStatus(Shift $shift)
    {
        try {
            $shift->update([
                'status' => !$shift->status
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

}
