<?php

namespace App\Models;

use Database\Factories\DemandJobFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DemandJob extends Model
{
    /** @use HasFactory<DemandJobFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_FULFILLED = 'fulfilled';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'demand_id',
        'job_category_id',
        'job_title',
        'quota',
        'male_quota',
        'female_quota',
        'basic_salary',
        'currency',
        'food_allowance',
        'food_allowance_amount',
        'accommodation',
        'transportation',
        'overtime',
        'contract_years',
        'working_hours_per_day',
        'working_days_per_week',
        'status',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'male_quota' => 'integer',
            'female_quota' => 'integer',
            'basic_salary' => 'decimal:2',
            'food_allowance_amount' => 'decimal:2',
            'contract_years' => 'integer',
            'working_hours_per_day' => 'integer',
            'working_days_per_week' => 'integer',
        ];
    }

    /**
     * Demand to which this job trade belongs.
     */
    public function demand(): BelongsTo
    {
        return $this->belongsTo(Demand::class);
    }

    /**
     * Master data job category.
     */
    public function jobCategory(): BelongsTo
    {
        return $this->belongsTo(JobCategory::class);
    }

    /**
     * Alias for jobCategory relation.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(JobCategory::class, 'job_category_id');
    }

    /**
     * Candidates assigned to this specific trade position.
     */
    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    /**
     * Determine whether this demand job position is active.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Calculate total monthly cash compensation including food allowance when applicable.
     */
    public function totalCompensation(): float
    {
        return (float) $this->basic_salary + (float) ($this->food_allowance_amount ?? 0);
    }

    /**
     * Format basic salary with currency prefix for tables and summaries.
     */
    public function formattedSalary(): string
    {
        $currency = $this->currency ?: 'USD';

        return $currency.' '.number_format((float) $this->basic_salary, 2);
    }

    /**
     * Scope query to only active demand jobs.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope query to jobs belonging to a given demand.
     */
    public function scopeForDemand(Builder $query, int $demandId): Builder
    {
        return $query->where('demand_id', $demandId);
    }
}
