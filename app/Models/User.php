<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'phone', 'role', 'status', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_RECEPTION = 'reception';

    public const ROLE_PRO = 'pro';

    public const ROLE_DOCUMENTATION = 'documentation';

    public const ROLE_ACCOUNT = 'account';

    public const ROLE_HEAD = 'head';

    public const ROLE_SUPERUSER = 'superuser';

    public const ROLES = [
        self::ROLE_RECEPTION => 'Reception',
        self::ROLE_PRO => 'PRO',
        self::ROLE_DOCUMENTATION => 'Documentation',
        self::ROLE_ACCOUNT => 'Account',
        self::ROLE_HEAD => 'Head',
        self::ROLE_SUPERUSER => 'Superuser',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSuperuser(): bool
    {
        return $this->role === self::ROLE_SUPERUSER;
    }

    public function isHead(): bool
    {
        return $this->role === self::ROLE_HEAD;
    }

    public function isAccount(): bool
    {
        return $this->role === self::ROLE_ACCOUNT;
    }

    public function isDocumentation(): bool
    {
        return $this->role === self::ROLE_DOCUMENTATION;
    }

    public function isPro(): bool
    {
        return $this->role === self::ROLE_PRO;
    }

    public function isReception(): bool
    {
        return $this->role === self::ROLE_RECEPTION;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles, true);
        }

        return $this->role === $roles;
    }

    /**
     * Candidates assigned to this staff member / PRO.
     */
    public function assignedCandidates(): HasMany
    {
        return $this->hasMany(Candidate::class, 'pro_id');
    }

    /**
     * Candidates registered by this staff member.
     */
    public function registeredCandidates(): HasMany
    {
        return $this->hasMany(Candidate::class, 'created_by');
    }

    /**
     * Candidate documents uploaded by this staff member.
     */
    public function uploadedDocuments(): HasMany
    {
        return $this->hasMany(CandidateDocument::class, 'uploaded_by');
    }

    /**
     * Candidate documents verified by this staff member.
     */
    public function verifiedDocuments(): HasMany
    {
        return $this->hasMany(CandidateDocument::class, 'verified_by');
    }

    /**
     * Physical passport movements logged by this staff member.
     */
    public function handledPassportMovements(): HasMany
    {
        return $this->hasMany(PassportMovement::class, 'handled_by');
    }

    /**
     * PRO commissions earned by this user.
     */
    public function proCommissions(): HasMany
    {
        return $this->hasMany(ProCommission::class, 'pro_id');
    }

    /**
     * Candidate payments / receipts issued by this staff member.
     */
    public function candidatePaymentsReceived(): HasMany
    {
        return $this->hasMany(CandidatePayment::class, 'received_by');
    }

    /**
     * Expenses recorded by this staff member.
     */
    public function recordedExpenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'recorded_by');
    }

    /**
     * Expenses approved by this head / manager.
     */
    public function approvedExpenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'approved_by');
    }

    /**
     * Total commissions earned (approved + paid) for this PRO.
     */
    public function totalProCommissionsEarned(): float
    {
        return (float) $this->proCommissions()
            ->whereIn('status', [ProCommission::STATUS_APPROVED, ProCommission::STATUS_PAID])
            ->sum('amount');
    }

    /**
     * Total commissions actually paid out to this PRO.
     */
    public function totalProCommissionsPaid(): float
    {
        return (float) $this->proCommissions()
            ->where('status', ProCommission::STATUS_PAID)
            ->sum('amount');
    }

    /**
     * Total commissions pending approval or pending disbursement.
     */
    public function totalProCommissionsPending(): float
    {
        return (float) $this->proCommissions()
            ->where('status', ProCommission::STATUS_PENDING)
            ->sum('amount');
    }

    /**
     * Determine whether this user holds executive management privileges.
     */
    public function isManagement(): bool
    {
        return in_array($this->role, [self::ROLE_HEAD, self::ROLE_SUPERUSER], true);
    }

    /**
     * Get the human-readable role label.
     */
    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    /**
     * Scope query to only active staff accounts.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope query to users holding a specific role.
     */
    public function scopeWithRole(Builder $query, string $role): Builder
    {
        return $query->where('role', $role);
    }

    /**
     * Scope query to active PRO sourcing agents.
     */
    public function scopePros(Builder $query): Builder
    {
        return $query->where('role', self::ROLE_PRO)->where('status', 'active');
    }
}
