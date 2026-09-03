<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
