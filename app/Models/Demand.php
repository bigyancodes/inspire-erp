<?php

namespace App\Models;

use Database\Factories\DemandFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Demand extends Model
{
    /** @use HasFactory<DemandFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_ACTIVE => 'Active',
        self::STATUS_COMPLETED => 'Completed',
        self::STATUS_EXPIRED => 'Expired',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'company_id',
        'country_id',
        'demand_code',
        'lot_number',
        'title',
        'approval_date',
        'expiry_date',
        'currency',
        'total_quota',
        'status',
        'terms_and_conditions',
        'notes',
        'created_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'approval_date' => 'date',
            'expiry_date' => 'date',
            'total_quota' => 'integer',
        ];
    }

    /**
     * Auto-generate demand code if missing on create.
     */
    protected static function booted(): void
    {
        static::creating(function (Demand $demand) {
            if (empty($demand->demand_code)) {
                $year = date('Y');
                $maxId = (int) static::withTrashed()->max('id') + 1;
                $demand->demand_code = 'DEM-'.$year.'-'.str_pad((string) $maxId, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Company that issued the demand.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Destination country for this demand.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Trades/positions listed under this demand.
     */
    public function demandJobs(): HasMany
    {
        return $this->hasMany(DemandJob::class);
    }

    /**
     * Candidates assigned to this demand.
     */
    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    /**
     * Staff member who created the demand.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Recalculate total quota based on demand jobs.
     */
    public function recalculateTotalQuota(): int
    {
        $total = (int) $this->demandJobs()->sum('quota');
        $this->updateQuietly(['total_quota' => $total]);

        return $total;
    }

    /**
     * Check if demand has passed its expiry date.
     */
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    /**
     * Determine whether this demand is currently active.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Calculate remaining open quota slots for this demand.
     */
    public function remainingQuota(): int
    {
        $assigned = $this->candidates_count ?? $this->candidates()->count();

        return max(0, (int) $this->total_quota - (int) $assigned);
    }

    /**
     * Scope query to only active demands.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope query to demands belonging to a specific overseas employer.
     */
    public function scopeForCompany(Builder $query, int $companyId): Builder
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Scope query to active demands expiring within the given number of days.
     */
    public function scopeExpiringWithin(Builder $query, int $days = 30): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE)
            ->whereNotNull('expiry_date')
            ->whereBetween('expiry_date', [now()->startOfDay(), now()->addDays($days)->endOfDay()]);
    }

    /**
     * Scope query for lot searches.
     */
    public function scopeSearchLot(Builder $query, string $term): Builder
    {
        $search = '%'.$term.'%';

        return $query->where(function (Builder $q) use ($search) {
            $q->where('lot_number', 'like', $search)
                ->orWhere('demand_code', 'like', $search)
                ->orWhere('title', 'like', $search)
                ->orWhereHas('company', function (Builder $cq) use ($search) {
                    $cq->where('name', 'like', $search);
                })
                ->orWhereHas('demandJobs', function (Builder $jq) use ($search) {
                    $jq->where('job_title', 'like', $search);
                });
        });
    }

    /**
     * Scope query for filtering and searching.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['q'])) {
            $query->searchLot($filters['q']);
        }

        if (! empty($filters['lot_number'])) {
            $query->where('lot_number', 'like', '%'.$filters['lot_number'].'%');
        }

        if (! empty($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
        }

        if (! empty($filters['country_id'])) {
            $query->where('country_id', $filters['country_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query;
    }
}
