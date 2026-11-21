<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\ProCommission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProCommission>
 */
class ProCommissionFactory extends Factory
{
    protected $model = ProCommission::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'commission_number' => 'COM-'.fake()->year().'-'.fake()->unique()->numerify('#####'),
            'pro_id' => User::factory(),
            'candidate_id' => Candidate::factory(),
            'amount' => fake()->randomElement([5000, 10000, 15000, 20000]),
            'status' => ProCommission::STATUS_PENDING,
            'approved_by' => null,
            'approved_at' => null,
            'paid_by' => null,
            'paid_at' => null,
            'expense_id' => null,
            'remarks' => fake()->sentence(),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProCommission::STATUS_APPROVED,
            'approved_by' => User::factory(),
            'approved_at' => now(),
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProCommission::STATUS_PAID,
            'approved_by' => User::factory(),
            'approved_at' => now()->subDays(2),
            'paid_by' => User::factory(),
            'paid_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ProCommission::STATUS_REJECTED,
            'approved_by' => User::factory(),
            'approved_at' => now(),
        ]);
    }

    public function forPro(User $pro): static
    {
        return $this->state(fn (array $attributes) => [
            'pro_id' => $pro->id,
        ]);
    }
}
