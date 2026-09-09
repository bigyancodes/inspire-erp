<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProCommissionController extends Controller
{
    /**
     * Display a listing of PRO commissions with role isolation.
     */
    public function index(Request $request): View
    {
        $this->authorizeAccess();

        $user = auth()->user();
        $isPro = $user->isPro();

        $query = ProCommission::with(['pro', 'candidate.demand.company', 'approvedBy', 'paidBy'])
            ->latest();

        // Role Isolation: PROs can ONLY view their own records!
        if ($isPro) {
            $query->where('pro_id', $user->id);
        } elseif ($request->filled('pro_id')) {
            $query->where('pro_id', $request->pro_id);
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search query
        if ($request->filled('q')) {
            $term = '%'.$request->q.'%';
            $query->where(function ($q) use ($term) {
                $q->where('commission_number', 'like', $term)
                    ->orWhereHas('candidate', function ($cq) use ($term) {
                        $cq->where('candidate_code', 'like', $term)
                            ->orWhere('first_name', 'like', $term)
                            ->orWhere('last_name', 'like', $term);
                    })
                    ->orWhereHas('pro', function ($pq) use ($term) {
                        $pq->where('name', 'like', $term)
                            ->orWhere('email', 'like', $term);
                    });
            });
        }

        $commissions = $query->paginate(15)->withQueryString();

        // KPI Calculations
        $baseStatQuery = ProCommission::query();
        if ($isPro) {
            $baseStatQuery->where('pro_id', $user->id);
        }

        $totalEarned = (float) (clone $baseStatQuery)
            ->whereIn('status', [ProCommission::STATUS_APPROVED, ProCommission::STATUS_PAID])
            ->sum('amount');

        $totalPaid = (float) (clone $baseStatQuery)
            ->where('status', ProCommission::STATUS_PAID)
            ->sum('amount');

        $totalPending = (float) (clone $baseStatQuery)
            ->where('status', ProCommission::STATUS_PENDING)
            ->sum('amount');

        $pros = $isPro ? collect([$user]) : User::where('role', User::ROLE_PRO)->where('status', 'active')->orderBy('name')->get();

        return view('accounts.commissions.index', compact(
            'commissions',
            'pros',
            'totalEarned',
            'totalPaid',
            'totalPending',
            'isPro'
        ));
    }

    /**
     * Show the form for creating a new commission ledger entry.
     */
    public function create(Request $request): View
    {
        $this->authorizeManagement();

        $pros = User::where('role', User::ROLE_PRO)->where('status', 'active')->orderBy('name')->get();
        $candidates = Candidate::with(['demand.company', 'pro'])
            ->orderBy('first_name')
            ->limit(100)
            ->get();

        $selectedCandidate = null;
        if ($request->filled('candidate_id')) {
            $selectedCandidate = Candidate::with('pro')->find($request->candidate_id);
        }

        return view('accounts.commissions.create', compact('pros', 'candidates', 'selectedCandidate'));
    }

    /**
     * Store a newly created PRO commission entry.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'pro_id' => ['required', 'exists:users,id'],
            'candidate_id' => ['required', 'exists:candidates,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $commission = ProCommission::create([
            'pro_id' => $validated['pro_id'],
            'candidate_id' => $validated['candidate_id'],
            'amount' => $validated['amount'],
            'status' => ProCommission::STATUS_PENDING,
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('accounts.commissions.index')
            ->with('success', 'PRO Commission voucher '.$commission->commission_number.' logged and awaiting management approval.');
    }

    /**
     * Approve a PRO commission voucher (Head or Superuser only).
     */
    public function approve(Request $request, ProCommission $commission): RedirectResponse
    {
        $this->authorizeApproval();

        if ($commission->status !== ProCommission::STATUS_PENDING) {
            return back()->with('info', 'This commission is already '.$commission->status.'.');
        }

        $commission->update([
            'status' => ProCommission::STATUS_APPROVED,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Commission voucher '.$commission->commission_number.' has been approved for payout.');
    }

    /**
     * Disburse / Pay an approved PRO commission.
     */
    public function pay(Request $request, ProCommission $commission): RedirectResponse
    {
        $this->authorizeManagement();

        if ($commission->status !== ProCommission::STATUS_APPROVED) {
            return back()->with('error', 'Only approved commissions can be paid out.');
        }

        // Find or create 'PRO Commission' ExpenseCategory
        $category = ExpenseCategory::firstOrCreate(
            ['code' => 'EXP-PRO-COMMISSION'],
            [
                'name' => 'Agent / PRO Commission',
                'applicable_to' => ExpenseCategory::APPLICABLE_AGENCY,
                'status' => 'active',
            ]
        );

        // Auto-create agency expense record for this payout
        $expense = Expense::create([
            'expense_category_id' => $category->id,
            'candidate_id' => $commission->candidate_id,
            'demand_id' => $commission->candidate?->demand_id,
            'title' => 'PRO Commission Payout - '.$commission->pro?->name.' ('.$commission->candidate?->full_name.')',
            'amount' => $commission->amount,
            'expense_date' => now(),
            'payee_name' => $commission->pro?->name,
            'payment_method' => Expense::METHOD_BANK_TRANSFER,
            'reference_no' => $commission->commission_number,
            'approval_status' => Expense::STATUS_APPROVED,
            'recorded_by' => auth()->id(),
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'notes' => 'Automatic disbursement record for '.$commission->commission_number,
        ]);

        $commission->update([
            'status' => ProCommission::STATUS_PAID,
            'paid_by' => auth()->id(),
            'paid_at' => now(),
            'expense_id' => $expense->id,
        ]);

        return back()->with('success', 'Commission voucher '.$commission->commission_number.' paid out successfully. Expense voucher '.$expense->expense_number.' created.');
    }

    /**
     * Authorize access to view commissions.
     */
    protected function authorizeAccess(): void
    {
        if (! auth()->user()->hasRole(['account', 'head', 'superuser', 'pro'])) {
            abort(403, 'Unauthorized. Access requires Accounts, PRO, or Management role.');
        }
    }

    /**
     * Authorize management of commissions (Account, Head, Superuser).
     */
    protected function authorizeManagement(): void
    {
        if (! auth()->user()->hasRole(['account', 'head', 'superuser'])) {
            abort(403, 'Unauthorized. Managing commission payouts requires Accounts or Management role.');
        }
    }

    /**
     * Authorize approval rights (Head or Superuser only).
     */
    protected function authorizeApproval(): void
    {
        if (! auth()->user()->hasRole(['head', 'superuser'])) {
            abort(403, 'Unauthorized. Approving commissions is strictly reserved for Head and Superuser.');
        }
    }
}
