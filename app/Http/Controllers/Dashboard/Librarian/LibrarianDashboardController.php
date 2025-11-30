<?php

namespace App\Http\Controllers\Dashboard\Librarian;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookLoan;
use App\Models\BookCategory;
use Illuminate\Http\Request;

class LibrarianDashboardController extends Controller
{
    public function index()
    {
        $this->authorize('read-library-dashboard');

        // Statistics
        $totalBooks = Book::count();
        $totalCategories = BookCategory::count();
        $totalLoans = BookLoan::where('status', 'borrowed')->count();
        $overdueLoans = BookLoan::where('status', 'overdue')->count();
        $availableBooks = Book::where('available_quantity', '>', 0)->count();
        $todayLoans = BookLoan::whereDate('loan_date', today())->count();

        // Recent loans
        $recentLoans = BookLoan::with(['book', 'student.user', 'teacher.user'])
            ->where('status', 'borrowed')
            ->orderBy('loan_date', 'desc')
            ->limit(5)
            ->get();

        // Overdue books
        $overdueBooks = BookLoan::with(['book', 'student.user', 'teacher.user'])
            ->where('status', 'overdue')
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();

        $data = [
            'title' => getMenuLabel('library-dashboard'),
            'mods' => 'librarian_dashboard',
            'totalBooks' => $totalBooks,
            'totalCategories' => $totalCategories,
            'totalLoans' => $totalLoans,
            'overdueLoans' => $overdueLoans,
            'availableBooks' => $availableBooks,
            'todayLoans' => $todayLoans,
            'recentLoans' => $recentLoans,
            'overdueBooks' => $overdueBooks
        ];

        return view($this->defaultLayout('dashboard.librarian.dashboard'), $data);
    }
}
