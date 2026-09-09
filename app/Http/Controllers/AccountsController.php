<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\CandidatePayment;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ProCommission;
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

        // Financial KPIs
        $totalRevenue = (float) CandidatePayment::valid()->sum('amount');
        $totalExpenses = (float) Expense::approved()->sum('amount');
        $netSurplus = $totalRevenue - $totalExpenses;

        $pendingExpensesCount = Expense::pending()->count();
        $pendingExpensesAmount = (float) Expense::pending()->sum('amount');

        $pendingCommissionsCount = ProCommission::pending()->count();
        $pendingCommissionsAmount = (float) ProCommission::pending()->sum('amount');
        $approvedUnpaidCommissionsCount = ProCommission::approved()->count();
        $approvedUnpaidCommissionsAmount = (float) ProCommission::approved()->sum('amount');

        // Total candidate receivables calculation
        $candidatesWithAgreed = Candidate::where('agreed_amount', '>', 0)->get();
        $totalAgreed = (float) $candidatesWithAgreed->sum('agreed_amount');
        $totalDiscount = (float) $candidatesWithAgreed->sum('discount_amount');
        $netExpected = max(0, $totalAgreed - $totalDiscount);
        $totalReceivableBalance = max(0, $netExpected - $totalRevenue);

        // Recent Payments
        $recentPayments = CandidatePayment::with(['candidate', 'receivedBy'])
            ->latest('receipt_date')
            ->latest('id')
            ->limit(5)
            ->get();

        // Pending Expenses needing review
        $pendingExpenses = Expense::with(['category', 'recordedBy', 'candidate'])
            ->pending()
            ->latest()
            ->limit(5)
            ->get();

        // Recent Expenses
        $recentExpenses = Expense::with(['category', 'recordedBy'])
            ->latest('expense_date')
            ->latest('id')
            ->limit(5)
            ->get();

        // Expense category breakdown
        $categoriesBreakdown = ExpenseCategory::withSum(['expenses' => function ($q) {
            $q->where('approval_status', Expense::STATUS_APPROVED);
        }], 'amount')
            ->orderByDesc('expenses_sum_amount')
            ->get();

        return view('accounts.index', compact(
            'totalRevenue',
            'totalExpenses',
            'netSurplus',
            'pendingExpensesCount',
            'pendingExpensesAmount',
            'pendingCommissionsCount',
            'pendingCommissionsAmount',
            'approvedUnpaidCommissionsCount',
            'approvedUnpaidCommissionsAmount',
            'netExpected',
            'totalReceivableBalance',
            'recentPayments',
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
