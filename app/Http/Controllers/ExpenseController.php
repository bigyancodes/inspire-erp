<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\Demand;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    /**
     * Display a listing of expenses with approval status filters.
     */
    public function index(Request $request): View
    {
        $this->authorizeAccess();

        $query = Expense::with(['category', 'candidate', 'demand.company', 'recordedBy', 'approvedBy'])
            ->latest('expense_date')
            ->latest('id');

        // Search title, voucher number, payee, reference
        if ($request->filled('q')) {
            $term = '%'.$request->q.'%';
            $query->where(function ($q) use ($term) {
                $q->where('expense_number', 'like', $term)
                    ->orWhere('title', 'like', $term)
                    ->orWhere('payee_name', 'like', $term)
                    ->orWhere('reference_no', 'like', $term)
                    ->orWhereHas('candidate', function ($cq) use ($term) {
                        $cq->where('candidate_code', 'like', $term)
                            ->orWhere('first_name', 'like', $term)
                            ->orWhere('last_name', 'like', $term);
                    });
            });
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('expense_category_id', $request->category_id);
        }

        // Approval status filter
        if ($request->filled('status')) {
            $query->where('approval_status', $request->status);
        }

        // Candidate filter
        if ($request->filled('candidate_id')) {
            $query->where('candidate_id', $request->candidate_id);
        }

        // Demand filter
        if ($request->filled('demand_id')) {
            $query->where('demand_id', $request->demand_id);
        }

        // Date range
        if ($request->filled('date_from')) {
            $query->whereDate('expense_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('expense_date', '<=', $request->date_to);
        }

        $expenses = $query->paginate(15)->withQueryString();

        $categories = ExpenseCategory::active()->orderBy('name')->get();
        $totalApproved = (float) Expense::approved()->sum('amount');
        $pendingCount = Expense::pending()->count();
        $pendingTotal = (float) Expense::pending()->sum('amount');

        return view('accounts.expenses.index', compact(
            'expenses',
            'categories',
            'totalApproved',
            'pendingCount',
            'pendingTotal'
        ));
    }

    /**
     * Show the form for recording a new agency or candidate expense.
     */
    public function create(Request $request): View
    {
        $this->authorizeAccess();

        $categories = ExpenseCategory::active()->orderBy('name')->get();
        $candidates = Candidate::orderBy('first_name')->limit(100)->get();
        $demands = Demand::where('status', Demand::STATUS_ACTIVE)->orderBy('lot_number')->get();

        $selectedCandidate = null;
        if ($request->filled('candidate_id')) {
            $selectedCandidate = Candidate::find($request->candidate_id);
        }

        return view('accounts.expenses.create', compact('categories', 'candidates', 'demands', 'selectedCandidate'));
    }

    /**
     * Store a newly recorded expense in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'candidate_id' => ['nullable', 'exists:candidates,id'],
            'demand_id' => ['nullable', 'exists:demands,id'],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
            'expense_date' => ['required', 'date'],
            'payee_name' => ['nullable', 'string', 'max:150'],
            'payment_method' => ['required', 'string', 'in:'.implode(',', array_keys(Expense::PAYMENT_METHODS))],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'bill_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $attachmentPath = null;
        if ($request->hasFile('bill_attachment')) {
            $attachmentPath = $request->file('bill_attachment')->store('expenses', 'public');
        }

        $expense = Expense::create([
            'expense_category_id' => $validated['expense_category_id'],
            'candidate_id' => $validated['candidate_id'] ?? null,
            'demand_id' => $validated['demand_id'] ?? null,
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'payee_name' => $validated['payee_name'] ?? null,
            'payment_method' => $validated['payment_method'],
            'reference_no' => $validated['reference_no'] ?? null,
            'bill_attachment' => $attachmentPath,
            'approval_status' => Expense::STATUS_PENDING,
            'recorded_by' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        AuditLog::record(
            'expense.logged',
            'Expense voucher #'.$expense->expense_number.' logged for NPR '.number_format((float) $expense->amount, 2).': '.$expense->title,
            $expense,
            null,
            $expense->toArray()
        );

        return redirect()->route('accounts.expenses.show', $expense)
            ->with('success', 'Expense voucher '.$expense->expense_number.' logged successfully and queued for management approval.');
    }

    /**
     * Display expense voucher details and approval timeline.
     */
    public function show(Expense $expense): View
    {
        $this->authorizeAccess();

        $expense->load(['category', 'candidate.demand.company', 'candidate.demandJob', 'demand.company', 'recordedBy', 'approvedBy']);

        return view('accounts.expenses.show', compact('expense'));
    }

    /**
     * Approve a pending expense (Head or Superuser only).
     */
    public function approve(Request $request, Expense $expense): RedirectResponse
    {
        $this->authorizeApproval();

        if ($expense->isApproved()) {
            return back()->with('info', 'This expense is already approved.');
        }

        $expense->update([
            'approval_status' => Expense::STATUS_APPROVED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);

        AuditLog::record(
            'expense.approved',
            'Expense voucher #'.$expense->expense_number.' (NPR '.number_format((float) $expense->amount, 2).') approved by '.auth()->user()->name,
            $expense,
            ['approval_status' => 'pending'],
            ['approval_status' => 'approved', 'approved_by' => auth()->id()]
        );

        return back()->with('success', 'Expense voucher '.$expense->expense_number.' approved successfully.');
    }

    /**
     * Reject a pending expense (Head or Superuser only).
     */
    public function reject(Request $request, Expense $expense): RedirectResponse
    {
        $this->authorizeApproval();

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $expense->update([
            'approval_status' => Expense::STATUS_REJECTED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        AuditLog::record(
            'expense.rejected',
            'Expense voucher #'.$expense->expense_number.' rejected by '.auth()->user()->name.': '.$validated['rejection_reason'],
            $expense,
            ['approval_status' => 'pending'],
            ['approval_status' => 'rejected', 'rejection_reason' => $validated['rejection_reason']]
        );

        return back()->with('success', 'Expense voucher '.$expense->expense_number.' has been rejected.');
    }

    /**
     * Authorize accounts staff access.
     */
    protected function authorizeAccess(): void
    {
        if (! auth()->user()->hasRole(['account', 'head', 'superuser'])) {
            abort(403, 'Unauthorized. Expense access requires Accounts or Management role.');
        }
    }

    /**
     * Authorize approval rights (Head or Superuser only).
     */
    protected function authorizeApproval(): void
    {
        if (! auth()->user()->hasRole(['head', 'superuser'])) {
            abort(403, 'Unauthorized. Approving or rejecting expenses is strictly reserved for Head and Superuser.');
        }
    }
}
