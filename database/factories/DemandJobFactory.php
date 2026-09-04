<?php

namespace Database\Factories;

use App\Models\Demand;
use App\Models\DemandJob;
use App\Models\JobCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DemandJob>
 */
class DemandJobFactory extends Factory
{
    protected $model = DemandJob::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quota = fake()->numberBetween(5, 50);
        $male = fake()->numberBetween(0, $quota);
        $female = $quota - $male;

        return [
            'demand_id' => Demand::factory(),
            'job_category_id' => JobCategory::factory(),
            'job_title' => fake()->jobTitle(),
            'quota' => $quota,
            'male_quota' => $male,
            'female_quota' => $female,
            'basic_salary' => fake()->numberBetween(1200, 3500),
            'currency' => 'AED',
            'food_allowance' => fake()->randomElement(['provided', 'allowance', 'self']),
            'food_allowance_amount' => null,
            'accommodation' => 'provided',
            'transportation' => 'provided',
            'overtime' => 'as_per_law',
            'contract_years' => 2,
            'working_hours_per_day' => 8,
            'working_days_per_week' => 6,
            'status' => 'active',
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
