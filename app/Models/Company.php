<?php

namespace App\Models;

use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    /** @use HasFactory<CompanyFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'code',
        'country_id',
        'city',
        'address',
        'registration_number',
        'contact_person',
        'contact_email',
        'contact_phone',
        'website',
        'status',
        'notes',
        'created_by',
    ];

    /**
     * Auto-generate company code if missing on create.
     */
    protected static function booted(): void
    {
        static::creating(function (Company $company) {
            if (empty($company->code)) {
                $maxId = (int) static::withTrashed()->max('id') + 1;
                $company->code = 'CMP-'.str_pad((string) $maxId, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Country of the overseas employer.
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Demands issued by this company.
     */
    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
    }

    /**
     * Job trades under this company's demands.
     */
    public function demandJobs(): HasManyThrough
    {
        return $this->hasManyThrough(DemandJob::class, Demand::class);
    }

    /**
     * Candidates assigned to demands under this company.
     */
    public function candidates(): HasManyThrough
    {
        return $this->hasManyThrough(Candidate::class, Demand::class);
    }

    /**
     * Staff member who registered this company.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Determine whether the company is currently active.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * Format city and country name into a readable location string.
     */
    public function displayLocation(): string
    {
        $parts = array_filter([
            $this->city,
            $this->relationLoaded('country') ? $this->country?->name : null,
        ]);

        return $parts !== [] ? implode(', ', $parts) : 'Unspecified';
    }

    /**
     * Scope query to only active companies.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope query to only inactive companies.
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_INACTIVE);
    }

    /**
     * Scope query to companies located in a specific destination country.
     */
    public function scopeForCountry(Builder $query, int $countryId): Builder
    {
        return $query->where('country_id', $countryId);
    }

    /**
     * Scope query for filtering and searching.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['q'])) {
            $search = '%'.$filters['q'].'%';
            $query->where(function (Builder $q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('code', 'like', $search)
                    ->orWhere('contact_person', 'like', $search)
                    ->orWhere('city', 'like', $search)
                    ->orWhere('registration_number', 'like', $search);
            });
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
