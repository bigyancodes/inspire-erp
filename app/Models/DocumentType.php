<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code', 'is_required', 'has_expiry', 'max_file_size_mb', 'allowed_extensions', 'status'])]
class DocumentType extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'has_expiry' => 'boolean',
            'max_file_size_mb' => 'integer',
        ];
    }

    /**
     * Uploaded candidate documents belonging to this document type.
     */
    public function candidateDocuments(): HasMany
    {
        return $this->hasMany(CandidateDocument::class);
    }

    /**
     * Determine whether this document type is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Parse the comma-separated allowed extensions into a normalized list.
     *
     * @return list<string>
     */
    public function allowedExtensionList(): array
    {
        if (empty($this->allowed_extensions)) {
            return ['pdf', 'jpg', 'jpeg', 'png'];
        }

        return array_values(array_filter(array_map(
            static fn (string $ext): string => strtolower(trim($ext)),
            explode(',', $this->allowed_extensions)
        )));
    }

    /**
     * Return the configured maximum upload size in kilobytes for Laravel validation rules.
     */
    public function maxFileSizeKb(): int
    {
        return max(1, (int) ($this->max_file_size_mb ?: 5)) * 1024;
    }

    /**
     * Scope query to only active document types.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope query to only mandatory compliance documents.
     */
    public function scopeRequired(Builder $query): Builder
    {
        return $query->where('is_required', true);
    }

    /**
     * Scope query to document types that track an expiration date.
     */
    public function scopeWithExpiry(Builder $query): Builder
    {
        return $query->where('has_expiry', true);
    }
}
