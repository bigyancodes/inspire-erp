<?php

namespace Database\Factories;

use App\Models\ExpenseCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExpenseCategory>
 */
class ExpenseCategoryFactory extends Factory
{
    protected $model = ExpenseCategory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true).' Fee',
            'code' => 'exp_'.fake()->unique()->lexify('?????'),
            'applicable_to' => fake()->randomElement([
                ExpenseCategory::APPLICABLE_CANDIDATE,
                ExpenseCategory::APPLICABLE_AGENCY,
                ExpenseCategory::APPLICABLE_BOTH,
            ]),
            'status' => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    public function forAgency(): static
    {
        return $this->state(fn (array $attributes) => [
            'applicable_to' => ExpenseCategory::APPLICABLE_AGENCY,
        ]);
    }

    public function forCandidates(): static
    {
        return $this->state(fn (array $attributes) => [
            'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE,
        ]);
    }
}
