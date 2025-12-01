<?php

namespace App\Http\Controllers\Dashboard\Student;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\EbookCategory;
use App\Models\EbookAccess;
use App\Models\EbookSetting;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StudentEbookController extends Controller
{
    public function catalog(Request $request)
    {
        $this->authorize('read-student-ebooks');

        // Get current student
        $student = Auth::user()->userable;
        
        // Get ebook IDs yang sudah ada pengajuan pending atau approved
        $ebookIdsWithAccess = [];
        if ($student && $student instanceof Student) {
            $ebookIdsWithAccess = EbookAccess::where('student_id', $student->id)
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
            'mods' => 'student_ebook',
            'ebooks' => $ebooks,
            'categories' => $categories,
            'existingAccess' => $existingAccess
        ];

        return view($this->defaultLayout('dashboard.student.ebook.catalog'), $data);
    }

    public function show(Ebook $ebook)
    {
        $this->authorize('read-student-ebooks');

        $student = Auth::user()->userable;
        $existingAccess = null;

        // Check if student already requested this ebook
        if ($student && $student instanceof Student) {
            $existingAccess = EbookAccess::where('student_id', $student->id)
                ->where('ebook_id', $ebook->id)
                ->whereIn('status', ['pending', 'approved', 'rejected'])
                ->orderBy('created_at', 'DESC')
                ->first();
        }

        $data = [
            'title' => 'Detail E-Book',
            'mods' => 'student_ebook',
            'ebook' => $ebook,
            'existingAccess' => $existingAccess
        ];

        return view($this->defaultLayout('dashboard.student.ebook.show'), $data);
    }

    public function myAccess()
    {
        $this->authorize('read-student-ebooks');

        $student = Auth::user()->userable;
        $accesses = collect();

        // Only get accesses if user is a student (only pending + approved)
        if ($student && $student instanceof Student) {
            $accesses = EbookAccess::with(['ebook', 'ebook.ebookCategory'])
                ->where('student_id', $student->id)
                ->whereIn('status', ['pending', 'approved'])
                ->orderBy('created_at', 'DESC')
                ->get();
        }

        $data = [
            'title' => 'Akses E-Book Saya',
            'mods' => 'student_ebook',
            'accesses' => $accesses
        ];

        return view($this->defaultLayout('dashboard.student.ebook.my-access'), $data);
    }

    public function requestAccess(Request $request, Ebook $ebook)
    {
        $this->authorize('request-student-ebooks');

        $student = Auth::user()->userable;
        $ebookSetting = EbookSetting::first();

        // Get settings with fallback values
        $maxEbooksPerStudent = $ebookSetting ? $ebookSetting->max_ebooks_per_student : 5;
        $accessDurationDays = $ebookSetting ? $ebookSetting->student_access_duration_days : 7;

        // Check max ebooks limit (count pending + approved only)
        $currentAccesses = EbookAccess::where('student_id', $student->id)
            ->whereIn('status', ['pending', 'approved'])
            ->count();

        if ($currentAccesses >= $maxEbooksPerStudent) {
            return response()->json([
                'success' => false,
                'message' => "Anda telah mencapai batas maksimal pengajuan e-book ({$maxEbooksPerStudent} e-book)"
            ], 400);
        }

        // Check if student already has pending or approved access
        $existingAccess = EbookAccess::where('student_id', $student->id)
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
            'student_id' => $student->id,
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
        $this->authorize('read-student-ebooks');

        // Check if access belongs to current student
        $student = Auth::user()->userable;
        if (!$student || $ebookAccess->student_id !== $student->id) {
            abort(403, 'Anda tidak memiliki akses ke e-book ini');
        }

        // Load ebook relation
        if (!$ebookAccess->ebook) {
            return redirect()->route('student.ebook.my-access')
                ->with('error', 'E-book tidak ditemukan');
        }

        $ebookAccess->load('ebook.ebookCategory');

        $data = [
            'title' => 'Detail E-Book',
            'mods' => 'student_ebook',
            'ebook' => $ebookAccess->ebook,
            'access' => $ebookAccess,
            'fromMyAccess' => true
        ];

        return view($this->defaultLayout('dashboard.student.ebook.show-from-access'), $data);
    }

    public function viewerEmbedded(EbookAccess $ebookAccess)
    {
        $this->authorize('read-student-ebooks');

        // Check if access belongs to current student
        $student = Auth::user()->userable;
        if (!$student || $ebookAccess->student_id !== $student->id) {
            abort(403, 'Anda tidak memiliki akses ke e-book ini');
        }

        // Check if access is approved and active
        if (!$ebookAccess->canAccess()) {
            return redirect()->route('student.ebook.my-access')
                ->with('error', 'Akses e-book Anda tidak aktif atau sudah berakhir');
        }

        // Load ebook relation
        if (!$ebookAccess->ebook) {
            return redirect()->route('student.ebook.my-access')
                ->with('error', 'E-book tidak ditemukan');
        }

        $ebookAccess->load('ebook.ebookCategory');

        $data = [
            'title' => $ebookAccess->ebook->title,
            'mods' => 'student_ebook',
            'access' => $ebookAccess,
            'ebook' => $ebookAccess->ebook
        ];

        return view($this->defaultLayout('dashboard.student.ebook.viewer-embedded'), $data);
    }

    public function viewer(EbookAccess $ebookAccess)
    {
        $this->authorize('read-student-ebooks');

        // Check if access belongs to current student
        $student = Auth::user()->userable;
        if ($ebookAccess->student_id !== $student->id) {
            abort(403, 'Anda tidak memiliki akses ke e-book ini');
        }

        // Check if access is approved and active
        if (!$ebookAccess->canAccess()) {
            return redirect()->route('student.ebook.my-access')
                ->with('error', 'Akses e-book Anda tidak aktif atau sudah berakhir');
        }

        $ebookAccess->load('ebook.ebookCategory');

        $data = [
            'title' => $ebookAccess->ebook->title . ' - Viewer',
            'access' => $ebookAccess,
            'ebook' => $ebookAccess->ebook
        ];

        // Return dedicated viewer layout (no sidebar, fullscreen)
        return view('dashboard.student.ebook.viewer', $data);
    }

    public function stream(EbookAccess $ebookAccess)
    {
        $this->authorize('read-student-ebooks');

        // Verify access
        $student = Auth::user()->userable;
        if ($ebookAccess->student_id !== $student->id) {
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
        $student = Auth::user()->userable;
        
        if ($ebookAccess->student_id !== $student->id) {
            return response()->json(['access' => false]);
        }

        return response()->json(['access' => $ebookAccess->canAccess()]);
    }
}
