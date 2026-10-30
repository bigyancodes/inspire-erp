<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'iso_code', 'dial_code', 'currency_code', 'currency_symbol', 'status'])]
class Country extends Model
{
    use HasFactory;

    /**
     * Overseas employers registered in this country.
     */
    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }

    /**
     * Demands targeting this destination country.
     */
    public function demands(): HasMany
    {
        return $this->hasMany(Demand::class);
    }

    /**
     * Determine whether this country is active for recruitment.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Format country name with ISO code for dropdowns and summaries.
     */
    public function formattedLabel(): string
    {
        return $this->iso_code ? "{$this->name} ({$this->iso_code})" : $this->name;
    }

    /**
     * Scope query to only active countries.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope query by country name, ISO code, or currency code.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $like = "%{$term}%";

        return $query->where(function (Builder $q) use ($like): void {
            $q->where('name', 'like', $like)
                ->orWhere('iso_code', 'like', $like)
                ->orWhere('currency_code', 'like', $like);
        });
    }
}
