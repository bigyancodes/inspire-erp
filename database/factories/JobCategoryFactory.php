<?php

namespace Database\Factories;

use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobCategory>
 */
class JobCategoryFactory extends Factory
{
    protected $model = JobCategory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->jobTitle(),
            'code' => 'JOB-'.strtoupper(fake()->unique()->lexify('????')),
            'skill_level' => fake()->randomElement([
                JobCategory::SKILL_UNSKILLED,
                JobCategory::SKILL_SEMI_SKILLED,
                JobCategory::SKILL_SKILLED,
                JobCategory::SKILL_PROFESSIONAL,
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

    public function skilled(): static
    {
        return $this->state(fn (array $attributes) => [
            'skill_level' => JobCategory::SKILL_SKILLED,
        ]);
    }

    public function unskilled(): static
    {
        return $this->state(fn (array $attributes) => [
            'skill_level' => JobCategory::SKILL_UNSKILLED,
        ]);
    }
}
