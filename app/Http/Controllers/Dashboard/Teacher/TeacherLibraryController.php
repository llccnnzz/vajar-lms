<?php

namespace App\Http\Controllers\Dashboard\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\BookLoan;
use App\Models\LibrarySetting;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TeacherLibraryController extends Controller
{
    public function index()
    {
        $this->authorize('read-teacher-library');

        $books = Book::with('bookCategory')
            ->where('available_quantity', '>', 0)
            ->orderBy('created_at', 'DESC')
            ->paginate(12);

        $categories = BookCategory::all();

        // Get existing loans for current teacher
        $teacher = Auth::user()->userable;
        $existingLoans = collect();

        if ($teacher && $teacher instanceof Teacher) {
            $existingLoans = BookLoan::where('teacher_id', $teacher->id)
                ->whereIn('status', ['borrowed', 'pending'])
                ->pluck('book_id');
        }

        $data = [
            'title' => 'E-Library',
            'mods' => 'teacher_library',
            'books' => $books,
            'categories' => $categories,
            'existingLoans' => $existingLoans
        ];

        return view($this->defaultLayout('dashboard.teacher.library.index'), $data);
    }

    public function show(Book $book)
    {
        $this->authorize('read-teacher-library');

        $teacher = Auth::user()->userable;
        $existingLoan = null;

        // Check if teacher already borrowed this book (only if user is a teacher)
        if ($teacher && $teacher instanceof Teacher) {
            $existingLoan = BookLoan::where('teacher_id', $teacher->id)
                ->where('book_id', $book->id)
                ->whereIn('status', ['borrowed', 'pending'])
                ->first();
        }

        $data = [
            'title' => 'Detail Buku',
            'mods' => 'teacher_library',
            'book' => $book,
            'existingLoan' => $existingLoan
        ];

        return view($this->defaultLayout('dashboard.teacher.library.show'), $data);
    }

    public function myLoans()
    {
        $this->authorize('read-teacher-library');

        $teacher = Auth::user()->userable;
        $loans = collect();

        // Only get loans if user is a teacher
        if ($teacher && $teacher instanceof Teacher) {
            $loans = BookLoan::with(['book', 'book.bookCategory'])
                ->where('teacher_id', $teacher->id)
                ->orderBy('created_at', 'DESC')
                ->get();
        }

        $data = [
            'title' => 'Peminjaman Saya',
            'mods' => 'teacher_library',
            'loans' => $loans
        ];

        return view($this->defaultLayout('dashboard.teacher.library.my-loans'), $data);
    }

    public function borrowBook(Request $request, Book $book)
    {
        $this->authorize('borrow-teacher-library');

        $teacher = Auth::user()->userable;
        $librarySetting = LibrarySetting::first();

        // Check if book is available
        if (!$book->isAvailable()) {
            return response()->json(['message' => 'Buku tidak tersedia'], 400);
        }

        // Get library settings with fallback values
        $maxBooksPerTeacher = $librarySetting ? $librarySetting->max_books_per_teacher : 5;
        $loanDurationDays = $librarySetting ? $librarySetting->loan_duration_days : 14;

        // Check max books per teacher
        $currentLoans = BookLoan::where('teacher_id', $teacher->id)
            ->where('status', 'borrowed')
            ->count();

        if ($currentLoans >= $maxBooksPerTeacher) {
            return response()->json(['message' => 'Anda telah mencapai batas maksimal peminjaman'], 400);
        }

        // Check if teacher already borrowed this book
        $existingLoan = BookLoan::where('teacher_id', $teacher->id)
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
            'teacher_id' => $teacher->id,
            'loan_date' => $loanDate,
            'due_date' => $dueDate,
            'status' => 'pending'
        ]);

        // Don't update book available quantity yet - wait for approval

        return response()->json(['message' => 'Buku berhasil dipinjam']);
    }
}
