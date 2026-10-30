<?php

namespace App\Enums;

enum ProcessingStage: string
{
    case Medical = 'medical';
    case Mol = 'mol';
    case Visa = 'visa';
    case Labour = 'labour';
    case Deployment = 'deployment';
    case Completed = 'completed';

    /**
     * Get the human-readable processing stage label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Medical => 'Medical Screening',
            self::Mol => 'MOL / Calling Permit',
            self::Visa => 'Visa Endorsement',
            self::Labour => 'FEIMS Labour Clearance',
            self::Deployment => 'Flight & Deployment',
            self::Completed => 'Deployment Complete',
        };
    }

    /**
     * Get the 1-indexed stage progression number.
     */
    public function stepNumber(): int
    {
        return match ($this) {
            self::Medical => 1,
            self::Mol => 2,
            self::Visa => 3,
            self::Labour => 4,
            self::Deployment => 5,
            self::Completed => 6,
        };
    }

    /**
     * Get the next stage in the processing pipeline, or null when completed.
     */
    public function next(): ?self
    {
        return match ($this) {
            self::Medical => self::Mol,
            self::Mol => self::Visa,
            self::Visa => self::Labour,
            self::Labour => self::Deployment,
            self::Deployment => self::Completed,
            self::Completed => null,
        };
    }

    /**
     * Calculate completion percentage (0 to 100) for this stage.
     */
    public function progressPercent(): int
    {
        return (int) round((($this->stepNumber() - 1) / 5) * 100);
    }

    /**
     * Get all processing stages as value => label pairs.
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
