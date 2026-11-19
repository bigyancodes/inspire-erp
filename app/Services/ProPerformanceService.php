<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\User;

class ProPerformanceService
{
    /**
     * Compute recruitment and commission performance metrics for a PRO agent.
     *
     * @return array{total_candidates: int, deployed_count: int, active_pipeline: int, conversion_rate: float, commission_earned: float, commission_paid: float, commission_pending: float}
     */
    public function summarizeForPro(User $pro): array
    {
        $total = Candidate::forPro($pro->id)->count();
        $deployed = Candidate::forPro($pro->id)->deployed()->count();
        $activePipeline = Candidate::forPro($pro->id)->activePipeline()->count();
        $conversionRate = $total > 0 ? round(($deployed / $total) * 100, 1) : 0.0;

        return [
            'total_candidates' => $total,
            'deployed_count' => $deployed,
            'active_pipeline' => $activePipeline,
            'conversion_rate' => $conversionRate,
            'commission_earned' => $pro->totalProCommissionsEarned(),
            'commission_paid' => $pro->totalProCommissionsPaid(),
            'commission_pending' => $pro->totalProCommissionsPending(),
        ];
    }
}
