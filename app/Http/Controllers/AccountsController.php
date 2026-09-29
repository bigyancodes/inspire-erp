<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountsController extends Controller
{
    /**
     * Display accounts and finance overview dashboard.
     */
    public function index(Request $request): View
    {
        $this->authorizeAccess();

        // Company Expense KPIs
        $totalExpenses = (float) Expense::approved()->sum('amount');
        $thisMonthExpenses = (float) Expense::approved()
            ->whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $pendingExpensesCount = Expense::pending()->count();
        $pendingExpensesAmount = (float) Expense::pending()->sum('amount');
        $rejectedExpensesCount = Expense::rejected()->count();

        // Pending Expenses needing review
        $pendingExpenses = Expense::with(['category', 'recordedBy'])
            ->pending()
            ->latest()
            ->limit(5)
            ->get();

        // Recent Approved Expenses
        $recentExpenses = Expense::with(['category', 'recordedBy', 'approvedBy'])
            ->latest('expense_date')
            ->latest('id')
            ->limit(8)
            ->get();

        // Expense category breakdown
        $categoriesBreakdown = ExpenseCategory::withSum(['expenses' => function ($q) {
            $q->where('approval_status', Expense::STATUS_APPROVED);
        }], 'amount')
            ->orderByDesc('expenses_sum_amount')
            ->get();

        return view('accounts.index', compact(
            'totalExpenses',
            'thisMonthExpenses',
            'pendingExpensesCount',
            'pendingExpensesAmount',
            'rejectedExpensesCount',
            'pendingExpenses',
            'recentExpenses',
            'categoriesBreakdown'
        ));
    }

    /**
     * Authorize accounts overview access.
     */
    protected function authorizeAccess(): void
    {
        if (! auth()->user()->hasRole(['account', 'head', 'superuser'])) {
            abort(403, 'Unauthorized. Accounts dashboard access requires financial management role.');
        }
    }
}
