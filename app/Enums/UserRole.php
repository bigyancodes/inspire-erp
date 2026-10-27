<?php

namespace App\Enums;

enum UserRole: string
{
    case Reception = 'reception';
    case Pro = 'pro';
    case Documentation = 'documentation';
    case Account = 'account';
    case Head = 'head';
    case Superuser = 'superuser';

    /**
     * Get the human-readable role label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Reception => 'Reception',
            self::Pro => 'PRO / Agent',
            self::Documentation => 'Documentation',
            self::Account => 'Account / Finance',
            self::Head => 'Head / Director',
            self::Superuser => 'Superuser (Admin)',
        };
    }

    /**
     * Get the Tailwind badge styling classes for the role.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Superuser => 'bg-purple-50 text-purple-700 border-purple-200',
            self::Head => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            self::Account => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Documentation => 'bg-sky-50 text-sky-700 border-sky-200',
            self::Pro => 'bg-amber-50 text-amber-700 border-amber-200',
            self::Reception => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    /**
     * Determine whether this role has executive management privileges.
     */
    public function isManagement(): bool
    {
        return match ($this) {
            self::Head, self::Superuser => true,
            default => false,
        };
    }

    /**
     * Determine whether this role can access financial modules.
     */
    public function canAccessFinance(): bool
    {
        return match ($this) {
            self::Account, self::Head, self::Superuser => true,
            default => false,
        };
    }

    /**
     * Get all roles as value => label pairs.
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
