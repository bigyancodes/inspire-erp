<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\CandidateFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidate extends Model
{
    /** @use HasFactory<CandidateFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_REGISTERED = 'registered';

    public const STATUS_SHORTLISTED = 'shortlisted';

    public const STATUS_INTERVIEW = 'interview';

    public const STATUS_SELECTED = 'selected';

    public const STATUS_VISA_APPLIED = 'visa_applied';

    public const STATUS_VISA_RECEIVED = 'visa_received';

    public const STATUS_DEPLOYED = 'deployed';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_REGISTERED => 'Registered',
        self::STATUS_SHORTLISTED => 'Shortlisted',
        self::STATUS_INTERVIEW => 'Interview',
        self::STATUS_SELECTED => 'Selected',
        self::STATUS_VISA_APPLIED => 'Visa Applied',
        self::STATUS_VISA_RECEIVED => 'Visa Received',
        self::STATUS_DEPLOYED => 'Deployed',
        self::STATUS_REJECTED => 'Rejected',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    public const MEDICAL_PENDING = 'pending';

    public const MEDICAL_FIT = 'fit';

    public const MEDICAL_UNFIT = 'unfit';

    public const MEDICAL_STATUSES = [
        self::MEDICAL_PENDING => 'Pending',
        self::MEDICAL_FIT => 'Fit',
        self::MEDICAL_UNFIT => 'Unfit',
    ];

    public const EXP_FRESHER = 'fresher';

    public const EXP_RETURNEE = 'returnee';

    public const EXPERIENCE_TYPES = [
        self::EXP_FRESHER => 'Fresher',
        self::EXP_RETURNEE => 'Returnee / Experienced',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'candidate_code',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'passport_number',
        'passport_issue_date',
        'passport_expiry_date',
        'passport_issue_place',
        'phone',
        'alt_phone',
        'email',
        'district',
        'province',
        'address',
        'experience_type',
        'experience_details',
        'medical_status',
        'status',
        'demand_id',
        'demand_job_id',
        'pro_id',
        'created_by',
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
            'date_of_birth' => 'date',
            'passport_issue_date' => 'date',
            'passport_expiry_date' => 'date',
        ];
    }

    /**
     * Normalize passport number to uppercase and trimmed string.
     */
    public function setPassportNumberAttribute(?string $value): void
    {
        $this->attributes['passport_number'] = $value !== null ? strtoupper(trim($value)) : null;
    }

    /**
     * Auto-generate candidate code if missing on create.
     */
    protected static function booted(): void
    {
        static::creating(function (Candidate $candidate) {
            if (empty($candidate->candidate_code)) {
                $year = date('Y');
                $maxId = (int) static::withTrashed()->max('id') + 1;
                $candidate->candidate_code = 'CND-'.$year.'-'.str_pad((string) $maxId, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Full Name accessor.
     */
    public function getFullNameAttribute(): string
    {
        $parts = array_filter([$this->first_name, $this->middle_name, $this->last_name]);

        return implode(' ', $parts);
    }

    /**
     * Age in years accessor.
     */
    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth ? Carbon::parse($this->date_of_birth)->age : null;
    }

    /**
     * Passport validity status (valid, expiring_soon, expired, unknown).
     */
    public function getPassportValidityStatusAttribute(): string
    {
        if (! $this->passport_expiry_date) {
            return 'unknown';
        }

        $expiry = Carbon::parse($this->passport_expiry_date);

        if ($expiry->isPast()) {
            return 'expired';
        }

        if ($expiry->diffInMonths(now()) < 6) {
            return 'expiring_soon';
        }

        return 'valid';
    }

    /**
     * Assigned PRO (Public Relations Officer).
     */
    public function pro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pro_id');
    }

    /**
     * Staff member who registered the candidate.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Assigned overseas demand.
     */
    public function demand(): BelongsTo
    {
        return $this->belongsTo(Demand::class, 'demand_id');
    }

    /**
     * Assigned specific trade position in the demand.
     */
    public function demandJob(): BelongsTo
    {
        return $this->belongsTo(DemandJob::class, 'demand_job_id');
    }

    /**
     * All uploaded documents (including previous versions).
     */
    public function documents(): HasMany
    {
        return $this->hasMany(CandidateDocument::class);
    }

    /**
     * Current active versions of candidate documents.
     */
    public function currentDocuments(): HasMany
    {
        return $this->hasMany(CandidateDocument::class)->where('is_current', true);
    }

    /**
     * Deployment processing lifecycle milestones (Medical, MOL, Visa, FEIMS, Flight).
     */
    public function processing(): HasOne
    {
        return $this->hasOne(CandidateProcessing::class);
    }

    /**
     * Physical passport custody movement history.
     */
    public function passportMovements(): HasMany
    {
        return $this->hasMany(PassportMovement::class)->latest('movement_date');
    }

    /**
     * Retrieve or initialize processing record for candidate.
     */
    public function getOrCreateProcessing(): CandidateProcessing
    {
        return $this->processing ?: $this->processing()->create([
            'current_stage' => CandidateProcessing::STAGE_MEDICAL,
        ]);
    }

    /**
     * Get document compliance checklist summary against active required document types.
     *
     * @return array<string, mixed>
     */
    public function getComplianceSummary(): array
    {
        $allTypes = DocumentType::where('status', 'active')->orderBy('is_required', 'desc')->orderBy('name')->get();
        $currentDocs = $this->currentDocuments()->with('verifier')->get()->keyBy('document_type_id');

        $items = [];
        $totalRequired = 0;
        $verifiedRequired = 0;

        foreach ($allTypes as $type) {
            $doc = $currentDocs->get($type->id);
            $status = $doc ? $doc->verification_status : 'missing';

            if ($type->is_required) {
                $totalRequired++;
                if ($status === CandidateDocument::STATUS_VERIFIED) {
                    $verifiedRequired++;
                }
            }

            $items[] = [
                'type' => $type,
                'document' => $doc,
                'status' => $status,
                'is_required' => $type->is_required,
            ];
        }

        $percentage = $totalRequired > 0 ? (int) round(($verifiedRequired / $totalRequired) * 100) : 100;

        return [
            'items' => $items,
            'total_required' => $totalRequired,
            'verified_required' => $verifiedRequired,
            'percentage' => $percentage,
            'is_compliant' => $verifiedRequired >= $totalRequired && $totalRequired > 0,
        ];
    }

    /**
     * Scope search query across identity, contacts, and passport.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        $search = '%'.$term.'%';

        return $query->where(function (Builder $q) use ($search) {
            $q->where('candidate_code', 'like', $search)
                ->orWhere('passport_number', 'like', $search)
                ->orWhere('first_name', 'like', $search)
                ->orWhere('middle_name', 'like', $search)
                ->orWhere('last_name', 'like', $search)
                ->orWhere('phone', 'like', $search)
                ->orWhere('email', 'like', $search)
                ->orWhere('district', 'like', $search);
        });
    }

    /**
     * Scope query with filters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['q'])) {
            $query->search($filters['q']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['medical_status'])) {
            $query->where('medical_status', $filters['medical_status']);
        }

        if (! empty($filters['experience_type'])) {
            $query->where('experience_type', $filters['experience_type']);
        }

        if (! empty($filters['demand_id'])) {
            $query->where('demand_id', $filters['demand_id']);
        }

        if (! empty($filters['pro_id'])) {
            $query->where('pro_id', $filters['pro_id']);
        }

        return $query;
    }
}
