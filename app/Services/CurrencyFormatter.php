<?php

namespace App\Services;

class CurrencyFormatter
{
    /**
     * Format a numeric value with a currency code prefix (e.g., NPR 12,500.00).
     */
    public function format(float|int|string $amount, string $currency = 'NPR', int $decimals = 2): string
    {
        $numeric = (float) $amount;
        $code = strtoupper(trim($currency)) ?: 'NPR';

        if ($numeric < 0) {
            return '-'.$code.' '.number_format(abs($numeric), $decimals);
        }

        return $code.' '.number_format($numeric, $decimals);
    }

    /**
     * Format large figures compactly for dashboard KPI cards (e.g., 1.5M, 42.3K).
     */
    public function compact(float|int $amount, string $currency = 'NPR'): string
    {
        $abs = abs((float) $amount);
        $sign = $amount < 0 ? '-' : '';
        $code = strtoupper(trim($currency)) ?: 'NPR';

        if ($abs >= 1_000_000) {
            return $sign.$code.' '.number_format($abs / 1_000_000, 1).'M';
        }

        if ($abs >= 1_000) {
            return $sign.$code.' '.number_format($abs / 1_000, 1).'K';
        }

        return $sign.$code.' '.number_format($abs, 0);
    }
}
