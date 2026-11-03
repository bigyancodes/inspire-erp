<?php

namespace App\Models;

use Database\Factories\CandidateProcessingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CandidateProcessing extends Model
{
    /** @use HasFactory<CandidateProcessingFactory> */
    use HasFactory, SoftDeletes;

    // Stage 1: Medical
    public const MED_PENDING = 'pending';

    public const MED_FIT = 'fit';

    public const MED_UNFIT = 'unfit';

    // Stage 2: MOL
    public const MOL_PENDING = 'pending';

    public const MOL_APPROVED = 'approved';

    public const MOL_REJECTED = 'rejected';

    // Stage 3: Visa
    public const VISA_PENDING = 'pending';

    public const VISA_APPLIED = 'applied';

    public const VISA_RECEIVED = 'received';

    public const VISA_REJECTED = 'rejected';

    // Stage 4: Labour / FEIMS
    public const LABOUR_PENDING = 'pending';

    public const LABOUR_APPROVED = 'approved';

    public const LABOUR_REJECTED = 'rejected';

    // Stage 5: Deployment
    public const DEP_PENDING = 'pending';

    public const DEP_TICKET_ISSUED = 'ticket_issued';

    public const DEP_DEPARTED = 'departed';

    public const DEP_CANCELLED = 'cancelled';

    // Stages
    public const STAGE_MEDICAL = 'medical';

    public const STAGE_MOL = 'mol';

    public const STAGE_VISA = 'visa';

    public const STAGE_LABOUR = 'labour';

    public const STAGE_DEPLOYMENT = 'deployment';

    public const STAGE_COMPLETED = 'completed';

    public const STAGES = [
        self::STAGE_MEDICAL => 'Medical Screening',
        self::STAGE_MOL => 'MOL / Calling Permit',
        self::STAGE_VISA => 'Visa Endorsement',
        self::STAGE_LABOUR => 'FEIMS Labour Clearance',
        self::STAGE_DEPLOYMENT => 'Flight & Deployment',
        self::STAGE_COMPLETED => 'Deployment Complete',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'candidate_id',
        'medical_center',
        'medical_date',
        'medical_expiry_date',
        'medical_report_number',
        'medical_status',
        'medical_notes',
        'mol_reference',
        'mol_submission_date',
        'mol_approval_date',
        'mol_expiry_date',
        'mol_status',
        'mol_notes',
        'visa_number',
        'visa_type',
        'visa_application_date',
        'visa_issue_date',
        'visa_expiry_date',
        'visa_status',
        'visa_notes',
        'feims_sticker_number',
        'insurance_policy_number',
        'insurance_expiry_date',
        'welfare_deposit_receipt',
        'labour_approval_date',
        'labour_status',
        'labour_notes',
        'airline_name',
        'flight_number',
        'ticket_pnr',
        'flight_date',
        'departure_time',
        'departure_airport',
        'transit_airport',
        'destination_airport',
        'deployment_status',
        'deployment_date',
        'deployment_notes',
        'current_stage',
        'updated_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'medical_date' => 'date',
            'medical_expiry_date' => 'date',
            'mol_submission_date' => 'date',
            'mol_approval_date' => 'date',
            'mol_expiry_date' => 'date',
            'visa_application_date' => 'date',
            'visa_issue_date' => 'date',
            'visa_expiry_date' => 'date',
            'insurance_expiry_date' => 'date',
            'labour_approval_date' => 'date',
            'flight_date' => 'date',
            'deployment_date' => 'date',
        ];
    }

    /**
     * Candidate being processed.
     */
    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    /**
     * Last staff member to update this processing record.
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getIsMedicalFitAttribute(): bool
    {
        return $this->medical_status === self::MED_FIT;
    }

    public function getIsMolApprovedAttribute(): bool
    {
        return $this->mol_status === self::MOL_APPROVED;
    }

    public function getIsVisaReceivedAttribute(): bool
    {
        return $this->visa_status === self::VISA_RECEIVED;
    }

    public function getIsLabourApprovedAttribute(): bool
    {
        return $this->labour_status === self::LABOUR_APPROVED;
    }

    public function getIsDeployedAttribute(): bool
    {
        return $this->deployment_status === self::DEP_DEPARTED;
    }

    /**
     * Compute progress across the 5 processing milestones (0% to 100%).
     */
    public function getOverallProgressPercentAttribute(): int
    {
        $points = 0;

        if ($this->is_medical_fit) {
            $points += 20;
        }

        if ($this->is_mol_approved) {
            $points += 20;
        }

        if ($this->is_visa_received) {
            $points += 20;
        }

        if ($this->is_labour_approved) {
            $points += 20;
        }

        if ($this->is_deployed) {
            $points += 20;
        } elseif ($this->deployment_status === self::DEP_TICKET_ISSUED) {
            $points += 10;
        }

        return $points;
    }

    /**
     * Get the human-readable label for the current processing stage.
     */
    public function stageLabel(): string
    {
        return self::STAGES[$this->current_stage] ?? ucfirst((string) $this->current_stage);
    }

    /**
     * Scope query to processing records currently at the given stage.
     */
    public function scopeAtStage(Builder $query, string $stage): Builder
    {
        return $query->where('current_stage', $stage);
    }

    /**
     * Scope query to candidates who have departed overseas.
     */
    public function scopeDeparted(Builder $query): Builder
    {
        return $query->where('deployment_status', self::DEP_DEPARTED);
    }

    /**
     * Scope query to candidates still awaiting medical clearance.
     */
    public function scopePendingMedical(Builder $query): Builder
    {
        return $query->where('medical_status', self::MED_PENDING);
    }
}
