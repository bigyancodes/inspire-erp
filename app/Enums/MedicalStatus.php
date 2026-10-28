<?php

namespace App\Enums;

enum MedicalStatus: string
{
    case Pending = 'pending';
    case Fit = 'fit';
    case Unfit = 'unfit';

    /**
     * Get the human-readable medical status label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Fit => 'Fit',
            self::Unfit => 'Unfit',
        };
    }

    /**
     * Get the Tailwind badge styling classes for this medical status.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-50 text-amber-700 border-amber-200',
            self::Fit => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Unfit => 'bg-rose-50 text-rose-700 border-rose-200',
        };
    }

    /**
     * Determine whether the candidate is cleared to proceed to visa/MOL stages.
     */
    public function isClearedForProcessing(): bool
    {
        return $this === self::Fit;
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
