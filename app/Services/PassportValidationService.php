<?php

namespace App\Services;

use Carbon\CarbonInterface;

class PassportValidationService
{
    public const MINIMUM_VALIDITY_MONTHS = 6;

    /**
     * Normalize a passport number by trimming whitespace, removing hyphens/spaces, and uppercasing.
     */
    public function normalize(string $passportNumber): string
    {
        return strtoupper((string) preg_replace('/[\s\-]+/', '', trim($passportNumber)));
    }

    /**
     * Validate standard alphanumeric passport format (6 to 12 characters).
     */
    public function isValidFormat(string $passportNumber): bool
    {
        $normalized = $this->normalize($passportNumber);

        return (bool) preg_match('/^[A-Z0-9]{6,12}$/', $normalized);
    }

    /**
     * Evaluate passport expiry health relative to international 6-month travel rules.
     *
     * @return array{status: string, days_remaining: int, is_travel_ready: bool}
     */
    public function evaluateValidity(?CarbonInterface $expiryDate, ?CarbonInterface $referenceDate = null): array
    {
        $today = ($referenceDate ?? now())->copy()->startOfDay();

        if ($expiryDate === null) {
            return [
                'status' => 'unknown',
                'days_remaining' => 0,
                'is_travel_ready' => false,
            ];
        }

        $expiry = $expiryDate->copy()->startOfDay();
        $daysRemaining = (int) $today->diffInDays($expiry, false);

        if ($daysRemaining < 0) {
            return [
                'status' => 'expired',
                'days_remaining' => $daysRemaining,
                'is_travel_ready' => false,
            ];
        }

        $minimumThreshold = $today->copy()->addMonths(self::MINIMUM_VALIDITY_MONTHS);

        if ($expiry->lt($minimumThreshold)) {
            return [
                'status' => 'expiring_soon',
                'days_remaining' => $daysRemaining,
                'is_travel_ready' => false,
            ];
        }

        return [
            'status' => 'valid',
            'days_remaining' => $daysRemaining,
            'is_travel_ready' => true,
        ];
    }
}
