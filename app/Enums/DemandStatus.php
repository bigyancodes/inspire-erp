<?php

namespace App\Enums;

enum DemandStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Expired = 'expired';
    case Cancelled = 'cancelled';

    /**
     * Get the human-readable demand status label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Completed => 'Completed',
            self::Expired => 'Expired',
            self::Cancelled => 'Cancelled',
        };
    }

    /**
     * Get the Tailwind badge styling classes for this demand status.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Active => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Completed => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            self::Expired => 'bg-amber-50 text-amber-700 border-amber-200',
            self::Cancelled => 'bg-rose-50 text-rose-700 border-rose-200',
        };
    }

    /**
     * Determine whether new candidates can still be allocated to this demand.
     */
    public function isAcceptingCandidates(): bool
    {
        return $this === self::Active;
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
