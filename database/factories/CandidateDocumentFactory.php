<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\CandidateDocument;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CandidateDocument>
 */
class CandidateDocumentFactory extends Factory
{
    protected $model = CandidateDocument::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ext = fake()->randomElement(['pdf', 'jpg', 'png']);
        $mime = match ($ext) {
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'png' => 'image/png',
        };

        $fileName = 'doc_'.fake()->uuid().'.'.$ext;

        return [
            'candidate_id' => Candidate::factory(),
            'document_type_id' => DocumentType::factory(),
            'file_name' => $fileName,
            'original_name' => fake()->word().'_scan.'.$ext,
            'file_path' => 'candidate_documents/1/'.$fileName,
            'file_size' => fake()->numberBetween(100000, 3000000),
            'mime_type' => $mime,
            'version' => 1,
            'is_current' => true,
            'expiry_date' => fake()->dateTimeBetween('+1 year', '+5 years'),
            'verification_status' => CandidateDocument::STATUS_PENDING,
            'verified_by' => null,
            'verified_at' => null,
            'rejection_reason' => null,
            'notes' => fake()->optional()->sentence(),
            'uploaded_by' => User::factory(),
        ];
    }

    public function verified(?User $user = null): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => CandidateDocument::STATUS_VERIFIED,
            'verified_by' => $user?->id ?? User::factory()->create(['role' => User::ROLE_DOCUMENTATION]),
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    public function rejected(string $reason = 'Document scan is blurry and edges are cropped.'): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => CandidateDocument::STATUS_REJECTED,
            'verified_by' => User::factory()->create(['role' => User::ROLE_DOCUMENTATION]),
            'verified_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'verification_status' => CandidateDocument::STATUS_PENDING,
            'verified_by' => null,
            'verified_at' => null,
            'rejection_reason' => null,
        ]);
    }

    public function previousVersion(int $version = 1): static
    {
        return $this->state(fn (array $attributes) => [
            'version' => $version,
            'is_current' => false,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expiry_date' => now()->subDays(10),
        ]);
    }

    public function expiringSoon(int $days = 15): static
    {
        return $this->state(fn (array $attributes) => [
            'expiry_date' => now()->addDays($days),
        ]);
    }

    public function pdf(): static
    {
        return $this->state(fn (array $attributes) => [
            'mime_type' => 'application/pdf',
            'original_name' => 'document.pdf',
        ]);
    }
}
