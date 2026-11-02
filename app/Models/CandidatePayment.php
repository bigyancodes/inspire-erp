<?php

namespace App\Models;

use Database\Factories\CandidatePaymentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'payment_number',
    'candidate_id',
    'amount',
    'payment_method',
    'payment_type',
    'reference_number',
    'receipt_date',
    'received_by',
    'status',
    'cancellation_reason',
    'cancelled_by',
    'cancelled_at',
    'remarks',
])]
class CandidatePayment extends Model
{
    /** @use HasFactory<CandidatePaymentFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_VALID = 'valid';

    public const STATUS_CANCELLED = 'cancelled';

    public const METHOD_CASH = 'cash';

    public const METHOD_BANK_TRANSFER = 'bank_transfer';

    public const METHOD_CHEQUE = 'cheque';

    public const METHOD_DIGITAL_WALLET = 'digital_wallet';

    public const METHOD_POS = 'pos';

    public const PAYMENT_METHODS = [
        self::METHOD_CASH => 'Cash',
        self::METHOD_BANK_TRANSFER => 'Bank Transfer',
        self::METHOD_CHEQUE => 'Cheque',
        self::METHOD_DIGITAL_WALLET => 'Digital Wallet (eSewa / Khalti)',
        self::METHOD_POS => 'POS / Card',
    ];

    public const TYPE_SERVICE_CHARGE = 'service_charge';

    public const TYPE_ADVANCE = 'advance';

    public const TYPE_MEDICAL = 'medical';

    public const TYPE_VISA_FEE = 'visa_fee';

    public const TYPE_ORIENTATION = 'orientation';

    public const TYPE_TICKET = 'ticket';

    public const TYPE_OTHER = 'other';

    public const PAYMENT_TYPES = [
        self::TYPE_SERVICE_CHARGE => 'Service Charge',
        self::TYPE_ADVANCE => 'Advance Deposit',
        self::TYPE_MEDICAL => 'Medical Screening Fee',
        self::TYPE_VISA_FEE => 'Visa / Processing Fee',
        self::TYPE_ORIENTATION => 'Pre-departure Orientation Fee',
        self::TYPE_TICKET => 'Air Ticket Fee',
        self::TYPE_OTHER => 'Other Fee',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'receipt_date' => 'date',
            'cancelled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (CandidatePayment $payment) {
            if (empty($payment->payment_number)) {
                $year = date('Y');
                $maxId = (int) static::withTrashed()->max('id') + 1;
                $payment->payment_number = 'RCP-'.$year.'-'.str_pad((string) $maxId, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function cancelledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function isValid(): bool
    {
        return $this->status === self::STATUS_VALID;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Get the human-readable payment method label.
     */
    public function paymentMethodLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? ucfirst(str_replace('_', ' ', (string) $this->payment_method));
    }

    /**
     * Get the human-readable payment type label.
     */
    public function paymentTypeLabel(): string
    {
        return self::PAYMENT_TYPES[$this->payment_type] ?? ucfirst(str_replace('_', ' ', (string) $this->payment_type));
    }

    public function scopeValid(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_VALID);
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    /**
     * Scope query to payments belonging to a specific candidate.
     */
    public function scopeForCandidate(Builder $query, int $candidateId): Builder
    {
        return $query->where('candidate_id', $candidateId);
    }

    /**
     * Scope query to payments recorded via a specific payment method.
     */
    public function scopeByMethod(Builder $query, string $method): Builder
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope query to receipts issued between two dates (inclusive).
     */
    public function scopeBetweenDates(Builder $query, string $from, string $to): Builder
    {
        return $query->whereBetween('receipt_date', [$from, $to]);
    }
}
