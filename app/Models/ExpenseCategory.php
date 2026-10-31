<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code', 'applicable_to', 'status'])]
class ExpenseCategory extends Model
{
    use HasFactory;

    public const APPLICABLE_CANDIDATE = 'candidate';

    public const APPLICABLE_AGENCY = 'agency';

    public const APPLICABLE_BOTH = 'both';

    public const APPLICABLE_OPTIONS = [
        self::APPLICABLE_CANDIDATE => 'Candidate Expense',
        self::APPLICABLE_AGENCY => 'Agency Overhead',
        self::APPLICABLE_BOTH => 'Both (Candidate & Agency)',
    ];

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * Determine whether this expense category is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get the human-readable applicability label.
     */
    public function applicableLabel(): string
    {
        return self::APPLICABLE_OPTIONS[$this->applicable_to] ?? ucfirst((string) $this->applicable_to);
    }

    /**
     * Determine whether this category can be charged to a candidate.
     */
    public function appliesToCandidate(): bool
    {
        return in_array($this->applicable_to, [self::APPLICABLE_CANDIDATE, self::APPLICABLE_BOTH], true);
    }

    /**
     * Determine whether this category can be recorded as agency overhead.
     */
    public function appliesToAgency(): bool
    {
        return in_array($this->applicable_to, [self::APPLICABLE_AGENCY, self::APPLICABLE_BOTH], true);
    }

    /**
     * Scope query to only active expense categories.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope query to categories matching a given applicability target (including "both").
     */
    public function scopeApplicableTo(Builder $query, string $target): Builder
    {
        if ($target === self::APPLICABLE_BOTH) {
            return $query->where('applicable_to', self::APPLICABLE_BOTH);
        }

        return $query->whereIn('applicable_to', [$target, self::APPLICABLE_BOTH]);
    }
}
