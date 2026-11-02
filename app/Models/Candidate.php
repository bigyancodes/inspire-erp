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
use Illuminate\Support\Collection;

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
        'agreed_amount',
        'discount_amount',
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
            'agreed_amount' => 'decimal:2',
            'discount_amount' => 'decimal:2',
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
     * Payments / receipts issued to this candidate.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(CandidatePayment::class)->latest('receipt_date');
    }

    /**
     * Direct expenses logged for this candidate.
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class)->latest('expense_date');
    }

    /**
     * PRO / Agent commissions linked to this candidate.
     */
    public function proCommissions(): HasMany
    {
        return $this->hasMany(ProCommission::class)->latest();
    }

    /**
     * Calculate net payable amount after discount.
     */
    public function netPayable(): float
    {
        return max(0, (float) $this->agreed_amount - (float) $this->discount_amount);
    }

    /**
     * Total valid payments received from candidate.
     */
    public function totalPaid(): float
    {
        return (float) $this->payments()->valid()->sum('amount');
    }

    /**
     * Total approved direct expenses incurred for candidate.
     */
    public function candidateExpensesTotal(): float
    {
        return (float) $this->expenses()->approved()->sum('amount');
    }

    /**
     * Net balance due from candidate.
     */
    public function balanceDue(): float
    {
        return max(0, $this->netPayable() - $this->totalPaid());
    }

    /**
     * Candidate Financial Summary details.
     *
     * @return array<string, mixed>
     */
    public function getFinancialSummary(): array
    {
        $agreed = (float) $this->agreed_amount;
        $discount = (float) $this->discount_amount;
        $net = $this->netPayable();
        $paid = $this->totalPaid();
        $balance = $this->balanceDue();
        $expenses = $this->candidateExpensesTotal();

        return [
            'agreed_amount' => $agreed,
            'discount_amount' => $discount,
            'net_payable' => $net,
            'total_paid' => $paid,
            'balance_due' => $balance,
            'direct_expenses' => $expenses,
            'is_fully_paid' => $agreed > 0 && $balance <= 0,
            'payment_progress' => $net > 0 ? min(100, (int) round(($paid / $net) * 100)) : 0,
        ];
    }

    /**
     * Generate chronological running ledger statement transactions.
     */
    public function getLedgerTransactions(): Collection
    {
        $events = collect();

        // 1. Initial Agreed Package Fee (Debit)
        if ((float) $this->agreed_amount > 0) {
            $events->push([
                'date' => $this->created_at ? $this->created_at->format('Y-m-d') : now()->format('Y-m-d'),
                'sort_date' => $this->created_at ? $this->created_at->toIso8601String() : now()->toIso8601String(),
                'type' => 'agreed_fee',
                'title' => 'Agreed Service Fee',
                'reference' => $this->candidate_code,
                'debit' => (float) $this->agreed_amount,
                'credit' => 0.0,
                'status' => 'posted',
                'notes' => 'Contractual agreed fee package',
            ]);
        }

        // 2. Agreed Discount (Credit)
        if ((float) $this->discount_amount > 0) {
            $events->push([
                'date' => $this->created_at ? $this->created_at->format('Y-m-d') : now()->format('Y-m-d'),
                'sort_date' => $this->created_at ? $this->created_at->toIso8601String() : now()->toIso8601String(),
                'type' => 'discount',
                'title' => 'Authorized Discount',
                'reference' => 'DISC-'.$this->candidate_code,
                'debit' => 0.0,
                'credit' => (float) $this->discount_amount,
                'status' => 'applied',
                'notes' => 'Special approved concession/discount',
            ]);
        }

        // 3. Payments Received
        foreach ($this->payments as $payment) {
            $isCancelled = $payment->isCancelled();
            $events->push([
                'date' => $payment->receipt_date ? $payment->receipt_date->format('Y-m-d') : $payment->created_at->format('Y-m-d'),
                'sort_date' => $payment->receipt_date ? $payment->receipt_date->toIso8601String() : $payment->created_at->toIso8601String(),
                'type' => 'payment',
                'title' => 'Payment: '.CandidatePayment::PAYMENT_TYPES[$payment->payment_type] ?? 'Payment',
                'reference' => $payment->payment_number,
                'debit' => 0.0,
                'credit' => $isCancelled ? 0.0 : (float) $payment->amount,
                'status' => $payment->status,
                'notes' => $isCancelled ? 'CANCELLED: '.$payment->cancellation_reason : ($payment->reference_number ? 'Ref: '.$payment->reference_number.' | ' : '').$payment->remarks,
            ]);
        }

        // 4. Candidate-specific Expenses (e.g. Visa fee paid by agency, medical test cost, ticket)
        foreach ($this->expenses as $expense) {
            $isApproved = $expense->isApproved();
            $events->push([
                'date' => $expense->expense_date ? $expense->expense_date->format('Y-m-d') : $expense->created_at->format('Y-m-d'),
                'sort_date' => $expense->expense_date ? $expense->expense_date->toIso8601String() : $expense->created_at->toIso8601String(),
                'type' => 'expense',
                'title' => 'Expense: '.$expense->title,
                'reference' => $expense->expense_number,
                'debit' => 0.0, // Informational direct expense tracked by agency
                'credit' => 0.0,
                'status' => $expense->approval_status,
                'notes' => 'Agency Incurred Expense: NPR '.number_format((float) $expense->amount, 2).($expense->payee_name ? ' to '.$expense->payee_name : ''),
                'expense_amount' => (float) $expense->amount,
            ]);
        }

        // Sort chronologically
        $sorted = $events->sortBy('sort_date')->values();

        // Calculate running balance
        $runningBalance = 0.0;

        return $sorted->map(function ($row) use (&$runningBalance) {
            $runningBalance += ($row['debit'] - $row['credit']);
            $row['running_balance'] = max(0, $runningBalance);

            return $row;
        });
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

    /**
     * Scope query to candidates still in the active recruitment pipeline.
     */
    public function scopeActivePipeline(Builder $query): Builder
    {
        return $query->whereNotIn('status', [
            self::STATUS_DEPLOYED,
            self::STATUS_REJECTED,
            self::STATUS_CANCELLED,
        ]);
    }

    /**
     * Scope query to deployed candidates.
     */
    public function scopeDeployed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DEPLOYED);
    }

    /**
     * Scope query to candidates assigned to a specific PRO agent.
     */
    public function scopeForPro(Builder $query, int $proId): Builder
    {
        return $query->where('pro_id', $proId);
    }

    /**
     * Scope query to candidates whose passport expires within the given number of months.
     */
    public function scopePassportExpiringWithin(Builder $query, int $months = 6): Builder
    {
        return $query->whereNotNull('passport_expiry_date')
            ->whereBetween('passport_expiry_date', [now()->startOfDay(), now()->addMonths($months)->endOfDay()]);
    }
}
