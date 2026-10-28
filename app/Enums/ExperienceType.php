<?php

namespace App\Enums;

enum ExperienceType: string
{
    case Fresher = 'fresher';
    case Returnee = 'returnee';

    /**
     * Get the human-readable experience type label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Fresher => 'Fresher',
            self::Returnee => 'Returnee / Experienced',
        };
    }

    /**
     * Get the Tailwind badge styling classes for this experience type.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Fresher => 'bg-sky-50 text-sky-700 border-sky-200',
            self::Returnee => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        };
    }

    /**
     * Determine whether the candidate has prior overseas employment history.
     */
    public function hasPriorOverseasExperience(): bool
    {
        return $this === self::Returnee;
    }

    /**
     * Get all experience types as value => label pairs.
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
