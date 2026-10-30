<?php

namespace App\Enums;

enum CommissionStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Paid = 'paid';

    /**
     * Get the human-readable commission status label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending Review',
            self::Approved => 'Approved (Unpaid)',
            self::Rejected => 'Rejected',
            self::Paid => 'Paid',
        };
    }

    /**
     * Get the Tailwind badge styling classes for this commission status.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-50 text-amber-700 border-amber-200',
            self::Approved => 'bg-sky-50 text-sky-700 border-sky-200',
            self::Rejected => 'bg-rose-50 text-rose-700 border-rose-200',
            self::Paid => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        };
    }

    /**
     * Determine whether this commission is ready for disbursement.
     */
    public function isPayable(): bool
    {
        return $this === self::Approved;
    }

    /**
     * Get all statuses as value => label pairs.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    /**
     * Get all backed string values.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }
}
