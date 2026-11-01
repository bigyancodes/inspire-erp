<?php

namespace App\Models;

use Database\Factories\AuditLogFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    /** @use HasFactory<AuditLogFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'action',
        'auditable_type',
        'auditable_id',
        'entity_name',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    /**
     * Staff user who performed the action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Associated subject model.
     */
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Record a new audit log event.
     */
    public static function record(
        string $action,
        string $description,
        ?Model $model = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $user = null
    ): self {
        $currentUser = $user ?? auth()->user();

        $entityName = null;
        if ($model) {
            $entityName = match (true) {
                isset($model->full_name) => $model->full_name.($model->candidate_code ? ' ('.$model->candidate_code.')' : ''),
                isset($model->name) => $model->name,
                isset($model->title) => $model->title,
                isset($model->receipt_number) => 'Receipt #'.$model->receipt_number,
                isset($model->voucher_number) => 'Voucher #'.$model->voucher_number,
                isset($model->lot_number) => 'Lot #'.$model->lot_number,
                default => class_basename($model).' #'.$model->getKey(),
            };
        }

        return static::create([
            'user_id' => $currentUser?->id,
            'user_name' => $currentUser?->name ?? 'System Process',
            'user_role' => $currentUser?->role ?? 'system',
            'action' => $action,
            'auditable_type' => $model ? get_class($model) : null,
            'auditable_id' => $model?->getKey(),
            'entity_name' => $entityName,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }

    /**
     * List attribute keys that changed between old and new values.
     *
     * @return list<string>
     */
    public function changedKeys(): array
    {
        $old = is_array($this->old_values) ? $this->old_values : [];
        $new = is_array($this->new_values) ? $this->new_values : [];

        return array_values(array_unique(array_merge(array_keys($old), array_keys($new))));
    }

    /**
     * Scope query to logs matching a given action name.
     */
    public function scopeForAction(Builder $query, string $action): Builder
    {
        return $query->where('action', $action);
    }

    /**
     * Scope query to logs performed by a specific user.
     */
    public function scopeByUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope query to logs targeting a specific auditable model instance.
     */
    public function scopeForModel(Builder $query, Model $model): Builder
    {
        return $query->where('auditable_type', $model::class)
            ->where('auditable_id', $model->getKey());
    }
}
