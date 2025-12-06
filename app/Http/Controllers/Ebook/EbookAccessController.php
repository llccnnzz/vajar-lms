<?php

namespace App\Http\Controllers\Ebook;

use App\Http\Controllers\Controller;
use App\Models\EbookAccess;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class EbookAccessController extends Controller
{
    public function index()
    {
        $this->authorize('manage-ebook-access');

        $data = [
            'title' => getMenuLabel('manajemen-akses-ebook'),
            'mods' => 'ebook_access',
            'breadcrumbs' => [
                ['name' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['name' => 'E-Book', 'url' => route('ebooks.index')],
                ['name' => 'Manajemen Akses', 'url' => '#']
            ]
        ];

        return view($this->defaultLayout('ebook.access.index'), $data);
    }

    public function getData(Request $request)
    {
        $this->authorize('manage-ebook-access');

        $query = EbookAccess::with(['ebook', 'student.user', 'teacher.user'])
            ->whereHas('ebook') // Only show access where ebook still exists
            ->orderBy('created_at', 'DESC');

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by type (student/teacher)
        if ($request->has('type') && $request->type !== 'all') {
            if ($request->type === 'student') {
                $query->whereNotNull('student_id');
            } else if ($request->type === 'teacher') {
                $query->whereNotNull('teacher_id');
            }
        }

        return DataTables::of($query->get())
            ->addIndexColumn()
            ->addColumn('user', function ($data) {
                $user = $data->getBorrowerName();
                $type = $data->getBorrowerType();
                $badge = $type === 'student' 
                    ? '<span class="badge bg-info">Siswa</span>' 
                    : '<span class="badge bg-success">Guru</span>';
                return $user . '<br>' . $badge;
            })
            ->addColumn('ebook_title', function ($data) {
                return $data->ebook ? $data->ebook->title : '<span class="text-danger">E-Book Dihapus</span>';
            })
            ->addColumn('request_date', function ($data) {
                return $data->access_date->format('d/m/Y');
            })
            ->addColumn('expiry_date', function ($data) {
                return $data->expiry_date->format('d/m/Y');
            })
            ->addColumn('status_badge', function ($data) {
                return $data->getStatusBadge();
            })
            ->addColumn('action', function ($data) {
                $actions = '';

                // Show approve/reject buttons only for pending status
                if ($data->isPending() && auth()->user()->can('approve-ebook-access')) {
                    $actions .= '<button class="btn btn-sm btn-success btn-approve" data-id="' . $data->hashid . '" title="Setujui">
                        <i class="mdi mdi-check"></i>
                    </button> ';
                }

                if ($data->isPending() && auth()->user()->can('reject-ebook-access')) {
                    $actions .= '<button class="btn btn-sm btn-danger btn-reject" data-id="' . $data->hashid . '" title="Tolak">
                        <i class="mdi mdi-close"></i>
                    </button>';
                }

                // Show detail button only if ebook exists
                if ($data->ebook) {
                    $actions .= ' <a href="' . route('ebooks.show', $data->ebook->hashid) . '" class="btn btn-sm btn-info" data-toggle="ajax" title="Detail E-Book">
                        <i class="mdi mdi-eye"></i>
                    </a>';
                }

                return $actions ?: '-';
            })
            ->rawColumns(['user', 'status_badge', 'action'])
            ->make(true);
    }

    public function approve(Request $request, EbookAccess $ebookAccess)
    {
        $this->authorize('approve-ebook-access');

        try {
            if ($ebookAccess->approve(auth()->id())) {
                return response()->json([
                    'success' => true,
                    'message' => 'Akses e-book berhasil disetujui'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Akses tidak dapat disetujui. Status bukan pending.'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function reject(Request $request, EbookAccess $ebookAccess)
    {
        $this->authorize('reject-ebook-access');

        $request->validate([
            'reason' => 'nullable|string|max:500'
        ]);

        try {
            $reason = $request->input('reason', 'Tidak ada alasan yang diberikan');

            if ($ebookAccess->reject(auth()->id(), $reason)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Akses e-book berhasil ditolak'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Akses tidak dapat ditolak. Status bukan pending.'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getPendingCount()
    {
        $this->authorize('manage-ebook-access');

        $count = EbookAccess::where('status', 'pending')->count();

        return response()->json(['count' => $count]);
    }
}
