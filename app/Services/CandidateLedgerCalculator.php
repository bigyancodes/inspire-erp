<?php

namespace App\Services;

use App\Models\Candidate;

class CandidateLedgerCalculator
{
    /**
     * Calculate complete financial balance and settlement status for a candidate.
     *
     * @return array{agreed_amount: float, discount_amount: float, net_payable: float, total_paid: float, balance_due: float, overpayment: float, status: string}
     */
    public function summarize(Candidate $candidate): array
    {
        $agreed = round((float) ($candidate->agreed_amount ?? 0), 2);
        $discount = round((float) ($candidate->discount_amount ?? 0), 2);
        $netPayable = round(max(0.0, $agreed - $discount), 2);

        $totalPaid = round((float) $candidate->payments()->valid()->sum('amount'), 2);
        $balanceDue = round(max(0.0, $netPayable - $totalPaid), 2);
        $overpayment = round(max(0.0, $totalPaid - $netPayable), 2);

        $status = match (true) {
            $netPayable <= 0.0 && $totalPaid <= 0.0 => 'not_billed',
            $balanceDue <= 0.0 => 'settled',
            $totalPaid > 0.0 => 'partial',
            default => 'unpaid',
        };

        return [
            'agreed_amount' => $agreed,
            'discount_amount' => $discount,
            'net_payable' => $netPayable,
            'total_paid' => $totalPaid,
            'balance_due' => $balanceDue,
            'overpayment' => $overpayment,
            'status' => $status,
        ];
    }
}
