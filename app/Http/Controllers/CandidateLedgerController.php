<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CandidateLedgerController extends Controller
{
    /**
     * Display the candidate running financial ledger and statement of account.
     */
    public function show(Candidate $candidate): View
    {
        $this->authorizeAccess();

        $candidate->load(['demand.company', 'demandJob', 'pro', 'payments.receivedBy', 'expenses.category', 'proCommissions.pro']);

        $summary = $candidate->getFinancialSummary();
        $ledger = $candidate->getLedgerTransactions();

        return view('accounts.ledger.show', compact('candidate', 'summary', 'ledger'));
    }

    /**
     * Update candidate agreed fee package and discount allowance.
     */
    public function updateFee(Request $request, Candidate $candidate): RedirectResponse
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'agreed_amount' => ['required', 'numeric', 'min:0'],
            'discount_amount' => ['required', 'numeric', 'min:0'],
        ]);

        if ($validated['discount_amount'] > $validated['agreed_amount']) {
            return back()->withErrors(['discount_amount' => 'Discount amount cannot exceed the agreed package fee.']);
        }

        $candidate->update([
            'agreed_amount' => $validated['agreed_amount'],
            'discount_amount' => $validated['discount_amount'],
        ]);

        return back()->with('success', 'Candidate financial agreement updated successfully.');
    }

    /**
     * Display printable statement of account for candidate.
     */
    public function printStatement(Candidate $candidate): View
    {
        $this->authorizeAccess();

        $candidate->load(['demand.company', 'demandJob', 'pro', 'payments.receivedBy', 'expenses.category']);

        $summary = $candidate->getFinancialSummary();
        $ledger = $candidate->getLedgerTransactions();

        return view('accounts.ledger.print', compact('candidate', 'summary', 'ledger'));
    }

    /**
     * Authorize viewing candidate ledger.
     */
    protected function authorizeAccess(): void
    {
        if (! auth()->user()->hasRole(['account', 'head', 'superuser', 'pro', 'reception'])) {
            abort(403, 'Unauthorized. Access requires Accounts, Reception, PRO, or Management role.');
        }
    }

    /**
     * Authorize modifying agreed fee and discounts.
     */
    protected function authorizeManagement(): void
    {
        if (! auth()->user()->hasRole(['account', 'head', 'superuser'])) {
            abort(403, 'Unauthorized. Updating billing agreement requires Accounts or Management role.');
        }
    }
}
