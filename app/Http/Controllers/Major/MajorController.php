<?php

namespace App\Http\Controllers\Major;

use App\Exports\MajorExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\MajorRequest;
use App\Models\ClassGroup;
use App\Models\Course;
use App\Models\Major;
use App\Models\Subject;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class MajorController extends Controller
{
    public function index()
    {
        $data = [
            'title' => getMenuLabel('data-jurusan'),
            'mods' => 'major',
            'action' => route('majors.store')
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
        return DataTables::of(Major::orderBy('created_at', 'DESC')->get())
            ->addColumn('hashid', function ($data) {
                return Hashids::encode($data->id);
            })->make();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MajorRequest $request)
    {
        try {
            $major = Major::create($request->only('name', 'short_name'));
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Major $major)
    {
        try {
            return response()->json([
                'data' => $major
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MajorRequest $request, Major $major)
    {
        try {
            $major->update($request->only('name', 'short_name'));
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Major $major)
    {
        try {
            $major->delete();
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

    public function updateStatus(Major $major)
    {
        try {
            DB::beginTransaction();

            $newStatus = !$major->status;

            // 1. Update Major status
            $major->update([
                'status' => $newStatus
            ]);

            // 2. Update ClassGroup status and get IDs for Course update
            $classGroupIds = ClassGroup::where('major_id', $major->id)->pluck('id');
            if ($classGroupIds->isNotEmpty()) {
                ClassGroup::whereIn('id', $classGroupIds)->update(['status' => $newStatus]);
            }

            // 3. Update Subject status and get IDs for Course update
            $subjectIds = Subject::where('major_id', $major->id)->pluck('id');
            if ($subjectIds->isNotEmpty()) {
                Subject::whereIn('id', $subjectIds)->update(['status' => $newStatus]);
            }

            // 4. Update Course status in affected ClassGroups or Subjects
            $courseStatus = $newStatus ? 'open' : 'close';
            if ($classGroupIds->isNotEmpty() && $subjectIds->isNotEmpty()) {
                Course::where(function ($query) use ($classGroupIds, $subjectIds) {
                    $query->whereIn('class_group_id', $classGroupIds)
                          ->orWhereIn('subject_id', $subjectIds);
                })->update(['status' => $courseStatus]);
            } elseif ($classGroupIds->isNotEmpty()) {
                Course::whereIn('class_group_id', $classGroupIds)->update(['status' => $courseStatus]);
            } elseif ($subjectIds->isNotEmpty()) {
                Course::whereIn('subject_id', $subjectIds)->update(['status' => $courseStatus]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Data telah diupdate'
            ]);
        } catch (Exception $e) {
            DB::rollBack();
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
            Major::destroy($id);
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

    public function export()
    {
        return Excel::download(new MajorExport, 'data-jurusan-' . date('Y-m-d-H-i-s') . '.xlsx');
    }
}
