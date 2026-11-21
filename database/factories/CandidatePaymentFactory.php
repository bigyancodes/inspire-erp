<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\CandidatePayment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CandidatePayment>
 */
class CandidatePaymentFactory extends Factory
{
    protected $model = CandidatePayment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payment_number' => 'RCP-'.fake()->year().'-'.fake()->unique()->numerify('#####'),
            'candidate_id' => Candidate::factory(),
            'amount' => fake()->randomElement([10000, 25000, 50000, 75000, 100000]),
            'payment_method' => fake()->randomElement([
                CandidatePayment::METHOD_CASH,
                CandidatePayment::METHOD_BANK_TRANSFER,
                CandidatePayment::METHOD_CHEQUE,
                CandidatePayment::METHOD_DIGITAL_WALLET,
            ]),
            'payment_type' => fake()->randomElement([
                CandidatePayment::TYPE_ADVANCE,
                CandidatePayment::TYPE_SERVICE_CHARGE,
                CandidatePayment::TYPE_MEDICAL,
                CandidatePayment::TYPE_VISA_FEE,
            ]),
            'reference_number' => 'TXN-'.fake()->bothify('??######'),
            'receipt_date' => fake()->dateTimeBetween('-2 months', 'now'),
            'received_by' => User::factory(),
            'status' => CandidatePayment::STATUS_VALID,
            'remarks' => fake()->sentence(),
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CandidatePayment::STATUS_CANCELLED,
            'cancellation_reason' => 'Duplicate payment entry cancelled by cashier',
            'cancelled_by' => User::factory(),
            'cancelled_at' => now(),
        ]);
    }

    public function cash(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => CandidatePayment::METHOD_CASH,
            'reference_number' => null,
        ]);
    }

    public function bankTransfer(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => CandidatePayment::METHOD_BANK_TRANSFER,
        ]);
    }

    public function forCandidate(Candidate $candidate): static
    {
        return $this->state(fn (array $attributes) => [
            'candidate_id' => $candidate->id,
        ]);
    }
}
