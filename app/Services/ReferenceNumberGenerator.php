<?php

namespace App\Services;

class ReferenceNumberGenerator
{
    /**
     * Format a yearly sequential ERP code (e.g., INS-2026-0042, RCP-2026-0001).
     */
    public function formatYearly(string $prefix, int $sequence, ?int $year = null, int $padLength = 4): string
    {
        $cleanPrefix = strtoupper(trim($prefix));
        $targetYear = $year ?? (int) date('Y');
        $padded = str_pad((string) max(1, $sequence), $padLength, '0', STR_PAD_LEFT);

        return "{$cleanPrefix}-{$targetYear}-{$padded}";
    }

    /**
     * Format a non-yearly sequential code (e.g., CMP-0015).
     */
    public function formatSequential(string $prefix, int $sequence, int $padLength = 4): string
    {
        $cleanPrefix = strtoupper(trim($prefix));
        $padded = str_pad((string) max(1, $sequence), $padLength, '0', STR_PAD_LEFT);

        return "{$cleanPrefix}-{$padded}";
    }

    /**
     * Check whether a string matches a valid yearly reference format for a given prefix.
     */
    public function matchesYearlyFormat(string $value, string $prefix): bool
    {
        $cleanPrefix = preg_quote(strtoupper(trim($prefix)), '/');

        return (bool) preg_match("/^{$cleanPrefix}-\d{4}-\d{4,}$/", $value);
    }
}
