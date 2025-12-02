<?php

namespace App\Http\Controllers\Dashboard\Ebook;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use App\Models\EbookAccess;
use App\Models\EbookCategory;
use Illuminate\Http\Request;

class EbookDashboardController extends Controller
{
    public function index()
    {
        $this->authorize('read-ebook-dashboard');

        // Statistics
        $totalEbooks = Ebook::count();
        $totalCategories = EbookCategory::count();
        // Active access = approved AND not yet expired (real-time check)
        $activeAccess = EbookAccess::where('status', 'approved')
            ->where('expiry_date', '>', now())
            ->count();
        $pendingRequests = EbookAccess::where('status', 'pending')->count();
        $rejectedRequests = EbookAccess::where('status', 'rejected')->count();
        $expiredAccess = EbookAccess::where('status', 'expired')->count();
        $todayRequests = EbookAccess::whereDate('created_at', today())->count();
        
        // Total file size (in MB)
        $totalFileSize = Ebook::sum('file_size');
        $totalFileSizeMB = round($totalFileSize, 2);

        // Recent approved access (only for active ebooks and not expired)
        $recentAccess = EbookAccess::with(['ebook', 'student.user', 'teacher.user'])
            ->whereHas('ebook') // Only access with active (not deleted) ebooks
            ->where('status', 'approved')
            ->where('expiry_date', '>', now()) // Only show non-expired access
            ->orderBy('approved_at', 'desc')
            ->limit(10)
            ->get();

        // Pending requests that need attention (only for active ebooks)
        $pendingAccess = EbookAccess::with(['ebook', 'student.user', 'teacher.user'])
            ->whereHas('ebook') // Only access with active (not deleted) ebooks
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Most requested ebooks (Top 10 only, no pagination)
        $popularEbooks = Ebook::withCount(['ebookAccesses' => function($q) {
                $q->where('status', 'approved');
            }])
            ->orderBy('ebook_accesses_count', 'desc')
            ->limit(10)
            ->get();

        $data = [
            'title' => getMenuLabel('ebook-dashboard'),
            'mods' => 'ebook_dashboard',
            'totalEbooks' => $totalEbooks,
            'totalCategories' => $totalCategories,
            'activeAccess' => $activeAccess,
            'pendingRequests' => $pendingRequests,
            'rejectedRequests' => $rejectedRequests,
            'expiredAccess' => $expiredAccess,
            'todayRequests' => $todayRequests,
            'totalFileSizeMB' => $totalFileSizeMB,
            'recentAccess' => $recentAccess,
            'pendingAccess' => $pendingAccess,
            'popularEbooks' => $popularEbooks
        ];

        return view($this->defaultLayout('ebook.dashboard.index'), $data);
    }
}
