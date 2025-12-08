<?php

namespace App\Http\Controllers\Announcement;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnnouncementRequest;
use App\Models\Announcement;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\DataTables;

class AnnouncementController extends Controller
{
    public function index()
    {
        $data = [
            'title' => getMenuLabel('pengumuman'),
            'mods' => 'announcement',
            'action' => route('announcements.store'),
        ];

        return view($this->defaultLayout('announcement.index'), $data);
    }

    public function getData()
    {
        return DataTables::of(Announcement::orderBy('created_at', 'DESC')->get())
            ->addColumn('show', function ($data) {
                $show = '';
                if (Carbon::now() < $data->start_time) {
                    $show = 'Belum Mulai';
                } else {
                    if (Carbon::now() > $data->start_time && Carbon::now() < $data->end_time) {
                        $show = 'Berlangsung';
                    } else if (Carbon::now() > $data->end_time) {
                        $show = 'Sudah Berakhir';
                    }
                }
                return $show;
            })
            ->addColumn('start_time', function ($data) {
                return Carbon::parse($data->start_time)->locale('id')->isoFormat('LLLL');
            })
            ->addColumn('end_time', function ($data) {
                return Carbon::parse($data->end_time)->locale('id')->isoFormat('LLLL');
            })
            ->addColumn('hashid', function ($data) {
                return Hashids::encode($data->id);
            })->make();
    }

    public function show(Announcement $announcement)
    {
        try {
            return response()->json([
                'data' => $announcement
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getMessage()
            ], 500);
        }
    }

    public function store(AnnouncementRequest $request)
    {
        try {
            $announcement = Announcement::create($request->only('title', 'content', 'recipient', 'start_time', 'end_time'));
            return response()->json([
                'message' => 'Data telah ditambahkan'
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() == '23000') {
                return response()->json([
                    'message' => 'Kode kelas tersebut sudah ada!',
                    'errors' => [
                        'code' => ['The class code already exists']
                    ]
                ], 422);
            } else {
                return response()->json([
                    'message' => $e->getMessage(),
                    'trace' => $e->getMessage()
                ], 500);
            }
        }
    }

    public function update(AnnouncementRequest $request, Announcement $announcement)
    {
        try {
            $announcement->update($request->only('title', 'content', 'recipient', 'start_time', 'end_time'));
            return response()->json([
                'message' => 'Data telah diupdate'
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() == '23000') {
                return response()->json([
                    'message' => 'Kode kelas tersebut sudah ada!',
                    'errors' => [
                        'code' => ['The class code already exists']
                    ]
                ], 422);
            } else {
                return response()->json([
                    'message' => $e->getMessage(),
                    'trace' => $e->getMessage()
                ], 500);
            }
        }
    }

    public function destroy(Announcement $announcement)
    {
        try {
            $announcement->delete();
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

    public function updateStatus(Announcement $announcement)
    {
        try {
            $announcement->update([
                'status' => !$announcement->status
            ]);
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
            Announcement::destroy($id);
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

    public function viewAnnouncments()
    {

    }
}
