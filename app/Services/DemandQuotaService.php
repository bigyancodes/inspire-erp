<?php

namespace App\Services;

use App\Models\Demand;
use App\Models\DemandJob;

class DemandQuotaService
{
    /**
     * Summarize quota allocation metrics for a demand lot.
     *
     * @return array{total_quota: int, filled: int, remaining: int, fill_rate: float, is_full: bool}
     */
    public function summarizeDemand(Demand $demand): array
    {
        $total = max(0, (int) $demand->total_quota);
        $filled = $demand->candidates_count ?? $demand->candidates()->count();
        $remaining = max(0, $total - $filled);
        $fillRate = $total > 0 ? round(min(100, ($filled / $total) * 100), 1) : 0.0;

        return [
            'total_quota' => $total,
            'filled' => (int) $filled,
            'remaining' => $remaining,
            'fill_rate' => $fillRate,
            'is_full' => $total > 0 && $filled >= $total,
        ];
    }

    /**
     * Summarize quota allocation metrics for an individual demand trade position.
     *
     * @return array{quota: int, filled: int, remaining: int, fill_rate: float, is_full: bool}
     */
    public function summarizeJob(DemandJob $job): array
    {
        $quota = max(0, (int) $job->quota);
        $filled = $job->candidates_count ?? $job->candidates()->count();
        $remaining = max(0, $quota - $filled);
        $fillRate = $quota > 0 ? round(min(100, ($filled / $quota) * 100), 1) : 0.0;

        return [
            'quota' => $quota,
            'filled' => (int) $filled,
            'remaining' => $remaining,
            'fill_rate' => $fillRate,
            'is_full' => $quota > 0 && $filled >= $quota,
        ];
    }
}
