<?php

namespace App\Enums;

enum CandidateStatus: string
{
    case Registered = 'registered';
    case Shortlisted = 'shortlisted';
    case Interview = 'interview';
    case Selected = 'selected';
    case VisaApplied = 'visa_applied';
    case VisaReceived = 'visa_received';
    case Deployed = 'deployed';
    case Rejected = 'rejected';
    case Cancelled = 'cancelled';

    /**
     * Get the human-readable status label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Registered => 'Registered',
            self::Shortlisted => 'Shortlisted',
            self::Interview => 'Interview',
            self::Selected => 'Selected',
            self::VisaApplied => 'Visa Applied',
            self::VisaReceived => 'Visa Received',
            self::Deployed => 'Deployed',
            self::Rejected => 'Rejected',
            self::Cancelled => 'Cancelled',
        };
    }

    /**
     * Get the Tailwind badge styling classes for the status.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Registered => 'bg-slate-100 text-slate-700 border-slate-200',
            self::Shortlisted => 'bg-sky-50 text-sky-700 border-sky-200',
            self::Interview => 'bg-amber-50 text-amber-700 border-amber-200',
            self::Selected => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            self::VisaApplied => 'bg-violet-50 text-violet-700 border-violet-200',
            self::VisaReceived => 'bg-teal-50 text-teal-700 border-teal-200',
            self::Deployed => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::Rejected => 'bg-rose-50 text-rose-700 border-rose-200',
            self::Cancelled => 'bg-zinc-100 text-zinc-600 border-zinc-200',
        };
    }

    /**
     * Determine whether the candidate is still in the active recruitment pipeline.
     */
    public function isActivePipeline(): bool
    {
        return ! $this->isTerminal();
    }

    /**
     * Determine whether this status is terminal (deployed, rejected, or cancelled).
     */
    public function isTerminal(): bool
    {
        return match ($this) {
            self::Deployed, self::Rejected, self::Cancelled => true,
            default => false,
        };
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
