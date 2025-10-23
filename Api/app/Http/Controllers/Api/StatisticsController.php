<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Loan;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function getActiveLoans()
    {
        $activeLoansCount = Loan::where('status', 'activo')->count();
        return response()->json(['success' => true, 'active_loans' => $activeLoansCount]);
    }

    public function getTopBooks()
    {
        $topBooks = Book::withCount('loanDetails')
            ->orderByDesc('loan_details_count')
            ->take(5)
            ->get();

        return response()->json(['success' => true, 'top_books' => $topBooks]);
    }

    public function getTopUsers()
    {
        $topUsers = User::withCount('loans')
            ->orderByDesc('loans_count')
            ->take(5)
            ->get();

        return response()->json(['success' => true, 'top_users' => $topUsers]);
    }

    public function getOverdueLoans()
    {
        $overdueLoans = Loan::with(['user', 'loanDetails.book'])
            ->where('return_date', '<', now())
            ->where('status', '!=', 'devuelto')
            ->get();

        return response()->json(['success' => true, 'overdue_loans' => $overdueLoans]);
    }
}
