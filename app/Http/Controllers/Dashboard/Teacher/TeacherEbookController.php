<?php

namespace App\Http\Controllers\Dashboard\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\EbookCategory;
use App\Models\EbookAccess;
use App\Models\EbookSetting;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TeacherEbookController extends Controller
{
    public function catalog(Request $request)
    {
        $this->authorize('read-teacher-ebooks');

        // Get current teacher
        $teacher = Auth::user()->userable;
        
        // Get ebook IDs yang sudah ada pengajuan pending atau approved
        $ebookIdsWithAccess = [];
        if ($teacher && $teacher instanceof Teacher) {
            $ebookIdsWithAccess = EbookAccess::where('teacher_id', $teacher->id)
                ->whereIn('status', ['pending', 'approved'])
                ->pluck('ebook_id')
                ->toArray();
        }

        // Query ebook yang belum ada pengajuan (exclude pending & approved)
        $query = Ebook::with('ebookCategory');
        
        if (!empty($ebookIdsWithAccess)) {
            $query->whereNotIn('id', $ebookIdsWithAccess);
        }

        // Filter by category if provided
        if ($request->has('category') && $request->category != 'all') {
            $query->where('ebook_category_id', $request->category);
        }

        // Search by title, author, or ISBN
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        $ebooks = $query->orderBy('created_at', 'DESC')->paginate(12);
        $categories = EbookCategory::all();

        // Keep for backward compatibility (tapi tidak dipakai lagi karena sudah di-filter di query)
        $existingAccess = $ebookIdsWithAccess;

        $data = [
            'title' => 'Katalog E-Book',
            'mods' => 'teacher_ebook',
            'ebooks' => $ebooks,
            'categories' => $categories,
            'existingAccess' => $existingAccess
        ];

        return view($this->defaultLayout('dashboard.teacher.ebook.catalog'), $data);
    }

    public function show(Ebook $ebook)
    {
        $this->authorize('read-teacher-ebooks');

        $teacher = Auth::user()->userable;
        $existingAccess = null;

        // Check if teacher already requested this ebook
        if ($teacher && $teacher instanceof Teacher) {
            $existingAccess = EbookAccess::where('teacher_id', $teacher->id)
                ->where('ebook_id', $ebook->id)
                ->whereIn('status', ['pending', 'approved', 'rejected'])
                ->orderBy('created_at', 'DESC')
                ->first();
        }

        $data = [
            'title' => 'Detail E-Book',
            'mods' => 'teacher_ebook',
            'ebook' => $ebook,
            'existingAccess' => $existingAccess
        ];

        return view($this->defaultLayout('dashboard.teacher.ebook.show'), $data);
    }

    public function myAccess()
    {
        $this->authorize('read-teacher-ebooks');

        $teacher = Auth::user()->userable;
        $accesses = collect();

        // Only get accesses if user is a teacher (only pending + approved)
        if ($teacher && $teacher instanceof Teacher) {
            $accesses = EbookAccess::with(['ebook', 'ebook.ebookCategory'])
                ->where('teacher_id', $teacher->id)
                ->whereIn('status', ['pending', 'approved'])
                ->orderBy('created_at', 'DESC')
                ->get();
        }

        $data = [
            'title' => 'Akses E-Book Saya',
            'mods' => 'teacher_ebook',
            'accesses' => $accesses
        ];

        return view($this->defaultLayout('dashboard.teacher.ebook.my-access'), $data);
    }

    public function requestAccess(Request $request, Ebook $ebook)
    {
        $this->authorize('request-teacher-ebooks');

        $teacher = Auth::user()->userable;
        $ebookSetting = EbookSetting::first();

        // Get settings with fallback values
        $maxEbooksPerTeacher = $ebookSetting ? $ebookSetting->max_ebooks_per_teacher : 10;
        $accessDurationDays = $ebookSetting ? $ebookSetting->teacher_access_duration_days : 14;

        // Check max ebooks limit (count pending + approved only)
        $currentAccesses = EbookAccess::where('teacher_id', $teacher->id)
            ->whereIn('status', ['pending', 'approved'])
            ->count();

        if ($currentAccesses >= $maxEbooksPerTeacher) {
            return response()->json([
                'success' => false,
                'message' => "Anda telah mencapai batas maksimal pengajuan e-book ({$maxEbooksPerTeacher} e-book)"
            ], 400);
        }

        // Check if teacher already has pending or approved access
        $existingAccess = EbookAccess::where('teacher_id', $teacher->id)
            ->where('ebook_id', $ebook->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingAccess) {
            if ($existingAccess->status === 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Permintaan akses Anda masih menunggu persetujuan'
                ], 400);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah memiliki akses ke e-book ini'
                ], 400);
            }
        }

        // Create access request (status: pending - wait for approval)
        $accessDate = Carbon::now();
        $expiryDate = $accessDate->copy()->addDays($accessDurationDays);

        EbookAccess::create([
            'ebook_id' => $ebook->id,
            'teacher_id' => $teacher->id,
            'access_date' => $accessDate,
            'expiry_date' => $expiryDate,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan akses e-book berhasil dikirim. Menunggu persetujuan admin.',
            'expiry_date' => $expiryDate->format('d/m/Y')
        ]);
    }

    public function showFromAccess(EbookAccess $ebookAccess)
    {
        $this->authorize('read-teacher-ebooks');

        // Check if access belongs to current teacher
        $teacher = Auth::user()->userable;
        if (!$teacher || $ebookAccess->teacher_id !== $teacher->id) {
            abort(403, 'Anda tidak memiliki akses ke e-book ini');
        }

        // Load ebook relation
        if (!$ebookAccess->ebook) {
            return redirect()->route('teacher.ebook.my-access')
                ->with('error', 'E-book tidak ditemukan');
        }

        $ebookAccess->load('ebook.ebookCategory');

        $data = [
            'title' => 'Detail E-Book',
            'mods' => 'teacher_ebook',
            'ebook' => $ebookAccess->ebook,
            'access' => $ebookAccess,
            'fromMyAccess' => true
        ];

        return view($this->defaultLayout('dashboard.teacher.ebook.show-from-access'), $data);
    }

    public function viewerEmbedded(EbookAccess $ebookAccess)
    {
        $this->authorize('read-teacher-ebooks');

        // Check if access belongs to current teacher
        $teacher = Auth::user()->userable;
        if (!$teacher || $ebookAccess->teacher_id !== $teacher->id) {
            abort(403, 'Anda tidak memiliki akses ke e-book ini');
        }

        // Check if access is approved and active
        if (!$ebookAccess->canAccess()) {
            return redirect()->route('teacher.ebook.my-access')
                ->with('error', 'Akses e-book Anda tidak aktif atau sudah berakhir');
        }

        // Load ebook relation
        if (!$ebookAccess->ebook) {
            return redirect()->route('teacher.ebook.my-access')
                ->with('error', 'E-book tidak ditemukan');
        }

        $ebookAccess->load('ebook.ebookCategory');

        $data = [
            'title' => $ebookAccess->ebook->title,
            'mods' => 'teacher_ebook',
            'access' => $ebookAccess,
            'ebook' => $ebookAccess->ebook
        ];

        return view($this->defaultLayout('dashboard.teacher.ebook.viewer-embedded'), $data);
    }

    public function viewer(EbookAccess $ebookAccess)
    {
        $this->authorize('read-teacher-ebooks');

        // Check if access belongs to current teacher
        $teacher = Auth::user()->userable;
        if ($ebookAccess->teacher_id !== $teacher->id) {
            abort(403, 'Anda tidak memiliki akses ke e-book ini');
        }

        // Check if access is approved and active
        if (!$ebookAccess->canAccess()) {
            return redirect()->route('teacher.ebook.my-access')
                ->with('error', 'Akses e-book Anda tidak aktif atau sudah berakhir');
        }

        $ebookAccess->load('ebook.ebookCategory');

        $data = [
            'title' => $ebookAccess->ebook->title . ' - Viewer',
            'access' => $ebookAccess,
            'ebook' => $ebookAccess->ebook
        ];

        // Return dedicated viewer layout (no sidebar, fullscreen)
        return view('dashboard.teacher.ebook.viewer', $data);
    }

    public function stream(EbookAccess $ebookAccess)
    {
        $this->authorize('read-teacher-ebooks');

        // Verify access
        $teacher = Auth::user()->userable;
        if ($ebookAccess->teacher_id !== $teacher->id) {
            abort(403);
        }

        if (!$ebookAccess->canAccess()) {
            abort(403, 'Akses e-book telah berakhir');
        }

        $filePath = storage_path('app/ebooks/' . $ebookAccess->ebook->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'File e-book tidak ditemukan');
        }

        // Stream file (not download)
        $mimeType = $ebookAccess->ebook->file_format === 'pdf' ? 'application/pdf' : 'application/octet-stream';

        return response()->file($filePath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . $ebookAccess->ebook->title . '.' . $ebookAccess->ebook->file_format . '"'
        ]);
    }

    public function checkAccess(EbookAccess $ebookAccess)
    {
        $teacher = Auth::user()->userable;
        
        if ($ebookAccess->teacher_id !== $teacher->id) {
            return response()->json(['access' => false]);
        }

        return response()->json(['access' => $ebookAccess->canAccess()]);
    }
}
