<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'expense_number' => 'EXP-'.fake()->year().'-'.fake()->unique()->numerify('#####'),
            'expense_category_id' => ExpenseCategory::factory(),
            'candidate_id' => null,
            'demand_id' => null,
            'title' => fake()->randomElement([
                'Embassy Visa Processing Attestation Fee',
                'Candidate Medical Screening Checkup',
                'Pre-departure Briefing & Hall Rental',
                'Office Internet & Communication Line',
                'Advertisement in Local Daily Newspaper',
                'Biometrics Center Service Charge',
            ]),
            'amount' => fake()->randomFloat(2, 1500, 45000),
            'expense_date' => fake()->dateTimeBetween('-1 month', 'now'),
            'payee_name' => fake()->company(),
            'payment_method' => fake()->randomElement([
                Expense::METHOD_CASH,
                Expense::METHOD_BANK_TRANSFER,
                Expense::METHOD_CHEQUE,
                Expense::METHOD_DIGITAL_WALLET,
            ]),
            'reference_no' => 'INV-'.fake()->numerify('####'),
            'approval_status' => Expense::STATUS_PENDING,
            'recorded_by' => User::factory(),
            'approved_by' => null,
            'approved_at' => null,
            'notes' => fake()->sentence(),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'approval_status' => Expense::STATUS_APPROVED,
            'approved_by' => User::factory(),
            'approved_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'approval_status' => Expense::STATUS_REJECTED,
            'approved_by' => User::factory(),
            'approved_at' => now(),
            'rejection_reason' => 'Missing official tax invoice / receipt voucher',
        ]);
    }

    public function forCandidate(Candidate $candidate): static
    {
        return $this->state(fn (array $attributes) => [
            'candidate_id' => $candidate->id,
            'demand_id' => $candidate->demand_id,
        ]);
    }

    public function agencyOverhead(): static
    {
        return $this->state(fn (array $attributes) => [
            'candidate_id' => null,
            'demand_id' => null,
        ]);
    }

    public function cash(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => Expense::METHOD_CASH,
        ]);
    }
}
