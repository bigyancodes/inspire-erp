<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code', 'skill_level', 'status'])]
class JobCategory extends Model
{
    use HasFactory;

    public const SKILL_UNSKILLED = 'unskilled';

    public const SKILL_SEMI_SKILLED = 'semi_skilled';

    public const SKILL_SKILLED = 'skilled';

    public const SKILL_PROFESSIONAL = 'professional';

    public const SKILL_LEVELS = [
        self::SKILL_UNSKILLED => 'Unskilled',
        self::SKILL_SEMI_SKILLED => 'Semi-Skilled',
        self::SKILL_SKILLED => 'Skilled',
        self::SKILL_PROFESSIONAL => 'Professional',
    ];

    /**
     * Demand job entries using this trade category.
     */
    public function demandJobs(): HasMany
    {
        return $this->hasMany(DemandJob::class);
    }

    /**
     * Determine whether this job category is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get the human-readable skill level label.
     */
    public function skillLevelLabel(): string
    {
        return self::SKILL_LEVELS[$this->skill_level] ?? ucfirst(str_replace('_', ' ', (string) $this->skill_level));
    }

    /**
     * Scope query to only active job categories.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope query to categories matching a specific skill level.
     */
    public function scopeBySkillLevel(Builder $query, string $skillLevel): Builder
    {
        return $query->where('skill_level', $skillLevel);
    }

    /**
     * Scope query by trade name or category code.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $like = "%{$term}%";

        return $query->where(function (Builder $q) use ($like): void {
            $q->where('name', 'like', $like)
                ->orWhere('code', 'like', $like);
        });
    }
}
