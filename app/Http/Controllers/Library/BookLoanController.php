<?php

namespace App\Http\Controllers\Library;

use App\Http\Controllers\Controller;
use App\Models\BookLoan;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class BookLoanController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Peminjaman Buku',
            'mods' => 'book_loan'
        ];

        return view($this->defaultLayout('library.book-loan.index'), $data);
    }

    public function getData(Request $request)
    {
        $query = BookLoan::with(['book.bookCategory', 'student.user']);

        // Apply filter if provided
        if ($request->has('filter') && $request->filter !== 'all') {
            $query->where('status', $request->filter);
        }

        $bookLoans = $query->orderBy('created_at', 'desc')->get();

        return DataTables::of($bookLoans)
            ->addIndexColumn()
            ->addColumn('book.title', function ($bookLoan) {
                return $bookLoan->book->title;
            })
            ->addColumn('student.user.name', function ($bookLoan) {
                return $bookLoan->student->user->name;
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
            ->make(true);
    }

    public function show(BookLoan $bookLoan)
    {
        $bookLoan->load(['book.bookCategory', 'student.user']);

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
}
