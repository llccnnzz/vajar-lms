<?php

namespace App\Http\Controllers\Library;

use App\Http\Controllers\Controller;
use App\Models\BookLoan;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BookLoanExport;
use App\Models\Notification;

class BookLoanController extends Controller
{
    public function index()
    {
        $students = \App\Models\Student::with('user')->orderBy('created_at', 'desc')->get();
        $teachers = \App\Models\Teacher::with('user')->orderBy('created_at', 'desc')->get();

        // Calculate statistics
        $stats = [
            'total_borrowed' => BookLoan::where('status', 'borrowed')->orWhere('status', 'overdue')->count(),
            'total_overdue' => BookLoan::where('status', 'overdue')->count(),
            'total_unpaid_fine' => BookLoan::where('fine_amount', '>', 0)
                ->whereNull('fine_paid_at')
                ->sum('fine_amount'),
            'total_paid_fine' => BookLoan::where('fine_amount', '>', 0)
                ->whereNotNull('fine_paid_at')
                ->sum('fine_amount')
        ];

        $data = [
            'title' => getMenuLabel('peminjaman-buku'),
            'mods' => 'book_loan',
            'students' => $students,
            'teachers' => $teachers,
            'stats' => $stats
        ];

        return view($this->defaultLayout('library.book-loan.index'), $data);
    }

    public function getData(Request $request)
    {
        $query = BookLoan::with(['book.bookCategory', 'student.user', 'teacher.user']);

        // Apply status filter if provided
        if ($request->has('filter') && $request->filter !== 'all') {
            $query->where('status', $request->filter);
        }

        // Apply student filter if provided
        if ($request->has('student') && $request->student !== 'all') {
            $query->where('student_id', $request->student);
        }

        // Apply teacher filter if provided
        if ($request->has('teacher') && $request->teacher !== 'all') {
            $query->where('teacher_id', $request->teacher);
        }

        // Apply date range filter if provided
        if ($request->has('date_from') && $request->has('date_to')) {
            $query->whereBetween('loan_date', [$request->date_from, $request->date_to]);
        } elseif ($request->has('date_from')) {
            $query->where('loan_date', '>=', $request->date_from);
        } elseif ($request->has('date_to')) {
            $query->where('loan_date', '<=', $request->date_to);
        }

        $bookLoans = $query->orderBy('created_at', 'desc')->get();

        return DataTables::of($bookLoans)
            ->addIndexColumn()
            ->addColumn('book.title', function ($bookLoan) {
                return $bookLoan->book->title;
            })
            ->addColumn('borrower_name', function ($bookLoan) {
                if ($bookLoan->student) {
                    return $bookLoan->student->user->name;
                } elseif ($bookLoan->teacher) {
                    return $bookLoan->teacher->user->name;
                }
                return '-';
            })
            ->addColumn('borrower_type', function ($bookLoan) {
                if ($bookLoan->student) {
                    return 'Siswa';
                } elseif ($bookLoan->teacher) {
                    return 'Guru';
                }
                return '-';
            })
            ->addColumn('borrower_identity', function ($bookLoan) {
                if ($bookLoan->student) {
                    return $bookLoan->student->identity_number;
                } elseif ($bookLoan->teacher) {
                    return $bookLoan->teacher->identity_number ?? '-';
                }
                return '-';
            })
            ->addColumn('loan_date', function ($bookLoan) {
                return $bookLoan->loan_date->format('d/m/Y');
            })
            ->addColumn('due_date', function ($bookLoan) {
                return $bookLoan->due_date->format('d/m/Y');
            })
            ->addColumn('status', function ($bookLoan) {
                return $bookLoan->status;
            })
            ->addColumn('fine_amount', function ($bookLoan) {
                return $bookLoan->fine_amount;
            })
            ->addColumn('hashid', function ($bookLoan) {
                return $bookLoan->hashid;
            })
            ->addColumn('book_title', function ($bookLoan) {
                return $bookLoan->book->title;
            })
            ->addColumn('can_extend', function ($bookLoan) {
                return $bookLoan->canExtend();
            })
            ->addColumn('fine_paid_at', function ($bookLoan) {
                return $bookLoan->fine_paid_at ? $bookLoan->fine_paid_at->format('d/m/Y H:i') : null;
            })
            ->addColumn('rejection_reason', function ($bookLoan) {
                return $bookLoan->rejection_reason;
            })
            ->make(true);
    }

    public function show(BookLoan $bookLoan)
    {
        $bookLoan->load(['book.bookCategory', 'student.user', 'teacher.user']);

        $data = [
            'title' => 'Detail Peminjaman',
            'bookLoan' => $bookLoan
        ];

        return view($this->defaultLayout('library.book-loan.show'), $data);
    }

    public function returnBook(Request $request, BookLoan $bookLoan)
    {
        try {
            $bookLoan->return_date = now();
            $bookLoan->status = 'returned';
            $bookLoan->save();

            // Update available quantity
            $book = $bookLoan->book;
            $book->available_quantity += 1;
            $book->save();

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil dikembalikan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function extendLoan(Request $request, BookLoan $bookLoan)
    {
        try {
            if (!$bookLoan->canExtend()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Peminjaman tidak dapat diperpanjang'
                ], 400);
            }

            $bookLoan->extendLoan();

            return response()->json([
                'success' => true,
                'message' => 'Peminjaman berhasil diperpanjang'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function approveLoan(Request $request, BookLoan $bookLoan)
    {
        $this->authorize('approve-book-loans');

        try {
            if ($bookLoan->approve(auth()->id())) {
                return response()->json([
                    'success' => true,
                    'message' => 'Peminjaman berhasil disetujui'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Peminjaman tidak dapat disetujui'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function rejectLoan(Request $request, BookLoan $bookLoan)
    {
        $this->authorize('reject-book-loans');

        try {
            $reason = $request->input('reason', 'Tidak ada alasan yang diberikan');

            if ($bookLoan->reject(auth()->id(), $reason)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Peminjaman berhasil ditolak'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Peminjaman tidak dapat ditolak'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function payFine(Request $request, BookLoan $bookLoan)
    {
        $this->authorize('pay-book-fines');

        try {
            // Check if fine is already paid
            if ($bookLoan->isFinePaid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Denda sudah dibayar sebelumnya'
                ], 400);
            }

            // Check if there's a fine to pay
            if ($bookLoan->fine_amount <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada denda yang harus dibayar'
                ], 400);
            }

            // Mark fine as paid
            if ($bookLoan->payFine()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Denda berhasil dibayar'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Gagal menandai denda sebagai sudah dibayar'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getStats(Request $request)
    {
        $this->authorize('read-book-loans');

        $query = BookLoan::query();

        // Apply same filters as getData method
        if ($request->has('filter') && $request->filter !== 'all') {
            $query->where('status', $request->filter);
        }

        if ($request->has('student') && $request->student !== 'all') {
            $query->where('student_id', $request->student);
        }

        if ($request->has('date_from') && $request->has('date_to')) {
            $query->whereBetween('loan_date', [$request->date_from, $request->date_to]);
        } elseif ($request->has('date_from')) {
            $query->where('loan_date', '>=', $request->date_from);
        } elseif ($request->has('date_to')) {
            $query->where('loan_date', '<=', $request->date_to);
        }

        $stats = [
            'total_borrowed' => (clone $query)->where('status', 'borrowed')->orWhere('status', 'overdue')->count(),
            'total_overdue' => (clone $query)->where('status', 'overdue')->count(),
            'total_unpaid_fine' => (clone $query)->where('fine_amount', '>', 0)
                ->whereNull('fine_paid_at')
                ->sum('fine_amount'),
            'total_paid_fine' => (clone $query)->where('fine_amount', '>', 0)
                ->whereNotNull('fine_paid_at')
                ->sum('fine_amount')
        ];

        return response()->json($stats);
    }

    public function exportExcel(Request $request)
    {
        $this->authorize('read-book-loans');

        try {
            // Get current filters
            $filters = [
                'status' => $request->get('filter', 'all'),
                'student' => $request->get('student', 'all'),
                'date_from' => $request->get('date_from'),
                'date_to' => $request->get('date_to'),
            ];

            // Generate filename with timestamp
            $filename = 'peminjaman_buku_' . now()->format('Y-m-d_H-i-s') . '.xlsx';

            return Excel::download(new BookLoanExport($filters), $filename);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat export: ' . $e->getMessage()
            ], 500);
        }
    }
}
