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

    public function getData()
    {
        $bookLoans = BookLoan::with(['book.bookCategory', 'student.user'])
            ->orderBy('created_at', 'desc')
            ->get();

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
            ->addColumn('fine_amount', function ($bookLoan) {
                return $bookLoan->fine_amount;
            })
            ->addColumn('action', function ($bookLoan) {
                $actions = '';

                if ($bookLoan->status === 'borrowed') {
                    if (auth()->user()->can('return-book-loans')) {
                        $actions .= '<a href="' . route('book-loans.return', $bookLoan->hashid) . '" class="btn btn-sm btn-success btn-return" data-book-title="' . $bookLoan->book->title . '">
                            <i class="mdi mdi-check"></i> Kembalikan
                        </a> ';
                    }

                    if ($bookLoan->canExtend() && auth()->user()->can('extend-book-loans')) {
                        $actions .= '<a href="' . route('book-loans.extend', $bookLoan->hashid) . '" class="btn btn-sm btn-warning btn-extend" data-book-title="' . $bookLoan->book->title . '">
                            <i class="mdi mdi-clock-plus"></i> Perpanjang
                        </a>';
                    }
                }

                return $actions;
            })
            ->rawColumns(['action'])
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
}
