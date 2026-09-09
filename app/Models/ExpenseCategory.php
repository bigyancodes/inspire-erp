<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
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

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
