<?php

namespace App\Models;

use Database\Factories\PassportMovementFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PassportMovement extends Model
{
    /** @use HasFactory<PassportMovementFactory> */
    use HasFactory;

    public const LOC_RECEPTION_SAFE = 'Reception Vault / Safe';

    public const LOC_DOCUMENTATION_DESK = 'Documentation Department';

    public const LOC_MEDICAL_CLINIC = 'Medical Center / GAMCA';

    public const LOC_EMBASSY = 'Embassy / VFS Global Consular';

    public const LOC_LABOUR_OFFICE = 'Department of Foreign Employment (FEIMS)';

    public const LOC_ACCOUNTS_DESK = 'Finance & Accounts Desk';

    public const LOC_CANDIDATE_HANDOVER = 'Handed to Candidate (Departure Handover)';

    public const LOC_AGENT_PRO = 'Returned to Sourcing PRO';

    public const LOCATIONS = [
        self::LOC_RECEPTION_SAFE,
        self::LOC_DOCUMENTATION_DESK,
        self::LOC_MEDICAL_CLINIC,
        self::LOC_EMBASSY,
        self::LOC_LABOUR_OFFICE,
        self::LOC_ACCOUNTS_DESK,
        self::LOC_CANDIDATE_HANDOVER,
        self::LOC_AGENT_PRO,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'candidate_id',
        'movement_date',
        'from_location',
        'to_location',
        'handled_by',
        'receiver_name',
        'purpose',
        'remarks',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'movement_date' => 'datetime',
        ];
    }

    /**
     * Candidate whose passport was moved.
     */
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    /**
     * Staff member who handled or recorded this movement.
     */
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /**
     * Staff member who handled or recorded this movement (alias for handledBy).
     */
    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /**
     * Determine whether this movement represents final handover to the candidate.
     */
    public function isHandedToCandidate(): bool
    {
        return $this->to_location === self::LOC_CANDIDATE_HANDOVER;
    }

    /**
     * Scope query to movements for a specific candidate.
     */
    public function scopeForCandidate(Builder $query, int $candidateId): Builder
    {
        return $query->where('candidate_id', $candidateId);
    }

    /**
     * Scope query to movements destined for a specific custody location.
     */
    public function scopeAtLocation(Builder $query, string $location): Builder
    {
        return $query->where('to_location', $location);
    }

    /**
     * Scope query ordered from most recent movement to oldest.
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('movement_date')->orderByDesc('id');
    }
}
