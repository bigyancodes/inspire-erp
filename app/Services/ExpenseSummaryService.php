<?php

namespace App\Services;

use App\Models\Expense;

class ExpenseSummaryService
{
    /**
     * Compute high-level expense totals across approval statuses and overhead vs. candidate allocation.
     *
     * @return array{approved_total: float, pending_total: float, rejected_total: float, agency_overhead_total: float, candidate_linked_total: float, pending_count: int}
     */
    public function summarize(?string $fromDate = null, ?string $toDate = null): array
    {
        $base = Expense::query();

        if ($fromDate !== null && $toDate !== null) {
            $base->betweenDates($fromDate, $toDate);
        }

        return [
            'approved_total' => round((float) (clone $base)->approved()->sum('amount'), 2),
            'pending_total' => round((float) (clone $base)->pending()->sum('amount'), 2),
            'rejected_total' => round((float) (clone $base)->rejected()->sum('amount'), 2),
            'agency_overhead_total' => round((float) (clone $base)->approved()->agencyOverhead()->sum('amount'), 2),
            'candidate_linked_total' => round((float) (clone $base)->approved()->whereNotNull('candidate_id')->sum('amount'), 2),
            'pending_count' => (clone $base)->pending()->count(),
        ];
    }
}
