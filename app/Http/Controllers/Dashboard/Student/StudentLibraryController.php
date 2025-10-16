<?php

namespace App\Http\Controllers\Dashboard\Student;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\BookLoan;
use App\Models\LibrarySetting;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StudentLibraryController extends Controller
{
    public function index()
    {
        $this->authorize('read-student-library');

        $books = Book::with('bookCategory')
            ->where('available_quantity', '>', 0)
            ->orderBy('created_at', 'DESC')
            ->paginate(12);

        $categories = BookCategory::all();

        $data = [
            'title' => 'E-Library',
            'mods' => 'student_library',
            'books' => $books,
            'categories' => $categories
        ];

        return view($this->defaultLayout('dashboard.student.library.index'), $data);
    }

    public function myLoans()
    {
        $this->authorize('read-student-library');

        $student = Auth::user()->userable;
        $loans = BookLoan::with(['book', 'book.bookCategory'])
            ->where('student_id', $student->id)
            ->orderBy('created_at', 'DESC')
            ->get();

        $data = [
            'title' => 'Peminjaman Saya',
            'mods' => 'student_library',
            'loans' => $loans
        ];

        return view($this->defaultLayout('dashboard.student.library.my-loans'), $data);
    }

    public function borrowBook(Request $request, Book $book)
    {
        $this->authorize('borrow-student-library');

        $student = Auth::user()->userable;
        $librarySetting = LibrarySetting::first();

        // Check if book is available
        if (!$book->isAvailable()) {
            return response()->json(['message' => 'Buku tidak tersedia'], 400);
        }

        // Get library settings with fallback values
        $maxBooksPerStudent = $librarySetting ? $librarySetting->max_books_per_student : 3;
        $loanDurationDays = $librarySetting ? $librarySetting->loan_duration_days : 7;

        // Check max books per student
        $currentLoans = BookLoan::where('student_id', $student->id)
            ->where('status', 'borrowed')
            ->count();

        if ($currentLoans >= $maxBooksPerStudent) {
            return response()->json(['message' => 'Anda telah mencapai batas maksimal peminjaman'], 400);
        }

        // Check if student already borrowed this book
        $existingLoan = BookLoan::where('student_id', $student->id)
            ->where('book_id', $book->id)
            ->where('status', 'borrowed')
            ->first();

        if ($existingLoan) {
            return response()->json(['message' => 'Anda sudah meminjam buku ini'], 400);
        }

        // Create loan
        $loanDate = Carbon::now();
        $dueDate = $loanDate->copy()->addDays($loanDurationDays);

        BookLoan::create([
            'book_id' => $book->id,
            'student_id' => $student->id,
            'loan_date' => $loanDate,
            'due_date' => $dueDate,
            'status' => 'pending'
        ]);

        // Don't update book available quantity yet - wait for approval

        return response()->json(['message' => 'Buku berhasil dipinjam']);
    }

    public function requestExtension(BookLoan $bookLoan)
    {
        $this->authorize('extend-student-library');

        $student = Auth::user()->userable;

        // Check if loan belongs to student
        if ($bookLoan->student_id !== $student->id) {
            return response()->json(['message' => 'Peminjaman tidak valid'], 400);
        }

        // Check if can extend
        if (!$bookLoan->canExtend()) {
            return response()->json(['message' => 'Peminjaman tidak dapat diperpanjang'], 400);
        }

        // Extend loan
        if ($bookLoan->extendLoan()) {
            return response()->json(['message' => 'Peminjaman berhasil diperpanjang']);
        }

        return response()->json(['message' => 'Gagal memperpanjang peminjaman'], 400);
    }

    public function returnBook(BookLoan $bookLoan)
    {
        $this->authorize('extend-student-library');

        $student = Auth::user()->userable;

        // Check if loan belongs to student
        if ($bookLoan->student_id !== $student->id) {
            return response()->json(['message' => 'Peminjaman tidak valid'], 400);
        }

        // Check if loan is still borrowed
        if ($bookLoan->status !== 'borrowed') {
            return response()->json(['message' => 'Buku sudah dikembalikan'], 400);
        }

        // Return book
        $bookLoan->update([
            'status' => 'returned',
            'return_date' => now()
        ]);

        // Update book available quantity
        $bookLoan->book->increment('available_quantity');

        return response()->json(['message' => 'Buku berhasil dikembalikan']);
    }
}
