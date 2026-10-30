<?php

namespace App\Enums;

enum SkillLevel: string
{
    case Unskilled = 'unskilled';
    case SemiSkilled = 'semi_skilled';
    case Skilled = 'skilled';
    case Professional = 'professional';

    /**
     * Get the human-readable skill level label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Unskilled => 'Unskilled / General Labor',
            self::SemiSkilled => 'Semi-Skilled',
            self::Skilled => 'Skilled Trade',
            self::Professional => 'Professional / Managerial',
        };
    }

    /**
     * Get the Tailwind badge styling classes for this skill level.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Unskilled => 'bg-slate-100 text-slate-700 border-slate-200',
            self::SemiSkilled => 'bg-sky-50 text-sky-700 border-sky-200',
            self::Skilled => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            self::Professional => 'bg-purple-50 text-purple-700 border-purple-200',
        };
    }

    /**
     * Determine whether trade certification or formal qualifications are typically expected.
     */
    public function requiresCertification(): bool
    {
        return match ($this) {
            self::Skilled, self::Professional => true,
            default => false,
        };
    }

    /**
     * Get all skill levels as value => label pairs.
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
