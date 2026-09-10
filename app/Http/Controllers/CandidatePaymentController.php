<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\CandidatePayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidatePaymentController extends Controller
{
    /**
     * Display a listing of candidate payments and receipt vouchers.
     */
    public function index(Request $request): View
    {
        $this->authorizeAccess();

        $query = CandidatePayment::with(['candidate', 'receivedBy'])
            ->latest('receipt_date')
            ->latest('id');

        // Search by receipt voucher number, candidate code, candidate name, or reference
        if ($request->filled('q')) {
            $term = '%'.$request->q.'%';
            $query->where(function ($q) use ($term) {
                $q->where('payment_number', 'like', $term)
                    ->orWhere('reference_number', 'like', $term)
                    ->orWhereHas('candidate', function ($cq) use ($term) {
                        $cq->where('candidate_code', 'like', $term)
                            ->orWhere('first_name', 'like', $term)
                            ->orWhere('last_name', 'like', $term)
                            ->orWhere('passport_number', 'like', $term);
                    });
            });
        }

        // Filter by Candidate
        if ($request->filled('candidate_id')) {
            $query->where('candidate_id', $request->candidate_id);
        }

        // Filter by Payment Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Payment Method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by Payment Type
        if ($request->filled('payment_type')) {
            $query->where('payment_type', $request->payment_type);
        }

        // Date range
        if ($request->filled('date_from')) {
            $query->whereDate('receipt_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('receipt_date', '<=', $request->date_to);
        }

        $payments = $query->paginate(15)->withQueryString();

        // Summary stats
        $totalCollected = (float) CandidatePayment::valid()->sum('amount');
        $validReceiptsCount = CandidatePayment::valid()->count();
        $cancelledReceiptsCount = CandidatePayment::cancelled()->count();

        return view('accounts.payments.index', compact(
            'payments',
            'totalCollected',
            'validReceiptsCount',
            'cancelledReceiptsCount'
        ));
    }

    /**
     * Show the form for creating a new candidate payment receipt.
     */
    public function create(Request $request): View
    {
        $this->authorizeAccess();

        $selectedCandidate = null;
        if ($request->filled('candidate_id')) {
            $selectedCandidate = Candidate::with(['demand.company', 'demandJob', 'payments'])->find($request->candidate_id);
        }

        // Candidate options for selection
        $candidates = Candidate::with(['demand.company', 'demandJob'])
            ->orderBy('first_name')
            ->limit(100)
            ->get();

        return view('accounts.payments.create', compact('selectedCandidate', 'candidates'));
    }

    /**
     * Store a newly created candidate payment receipt in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAccess();

        $validated = $request->validate([
            'candidate_id' => ['required', 'exists:candidates,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'string', 'in:'.implode(',', array_keys(CandidatePayment::PAYMENT_METHODS))],
            'payment_type' => ['required', 'string', 'in:'.implode(',', array_keys(CandidatePayment::PAYMENT_TYPES))],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'receipt_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $payment = CandidatePayment::create([
            'candidate_id' => $validated['candidate_id'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'payment_type' => $validated['payment_type'],
            'reference_number' => $validated['reference_number'] ?? null,
            'receipt_date' => $validated['receipt_date'],
            'received_by' => auth()->id(),
            'status' => CandidatePayment::STATUS_VALID,
            'remarks' => $validated['remarks'] ?? null,
        ]);

        AuditLog::record(
            'payment.received',
            'Candidate payment receipt #'.$payment->payment_number.' issued for NPR '.number_format((float) $payment->amount, 2),
            $payment,
            null,
            $payment->toArray()
        );

        return redirect()->route('accounts.payments.receipt', $payment)
            ->with('success', 'Receipt voucher '.$payment->payment_number.' issued successfully.');
    }

    /**
     * Display printable receipt voucher.
     */
    public function receipt(CandidatePayment $payment): View
    {
        $this->authorizeAccess();

        $payment->load(['candidate.demand.company', 'candidate.demandJob', 'candidate.pro', 'receivedBy', 'cancelledBy']);

        return view('accounts.payments.receipt', compact('payment'));
    }

    /**
     * Cancel an issued payment receipt voucher.
     */
    public function cancel(Request $request, CandidatePayment $payment): RedirectResponse
    {
        if (! auth()->user()->hasRole(['account', 'head', 'superuser'])) {
            abort(403, 'Unauthorized. Only accounts officers or management can cancel receipt vouchers.');
        }

        if ($payment->isCancelled()) {
            return back()->with('error', 'This receipt is already marked as cancelled.');
        }

        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $payment->update([
            'status' => CandidatePayment::STATUS_CANCELLED,
            'cancellation_reason' => $validated['cancellation_reason'],
            'cancelled_by' => auth()->id(),
            'cancelled_at' => now(),
        ]);

        AuditLog::record(
            'payment.cancelled',
            'Candidate payment receipt #'.$payment->payment_number.' cancelled: '.$validated['cancellation_reason'],
            $payment,
            ['status' => 'valid'],
            ['status' => 'cancelled', 'reason' => $validated['cancellation_reason']]
        );

        return back()->with('success', 'Receipt voucher '.$payment->payment_number.' has been cancelled.');
    }

    /**
     * Authorize payment management access (Account, Reception, Head, Superuser).
     */
    protected function authorizeAccess(): void
    {
        if (! auth()->user()->hasRole(['account', 'reception', 'head', 'superuser'])) {
            abort(403, 'Unauthorized. Access requires Accounts, Reception, or Management role.');
        }
    }
}
