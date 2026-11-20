<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Country;
use App\Models\Demand;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Demand>
 */
class DemandFactory extends Factory
{
    protected $model = Demand::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'country_id' => function (array $attributes) {
                return Company::find($attributes['company_id'])?->country_id ?? Country::factory();
            },
            'demand_code' => 'DEM-'.date('Y').'-'.fake()->unique()->numberBetween(1000, 9999),
            'lot_number' => (string) fake()->unique()->numberBetween(100000, 999999),
            'title' => fake()->jobTitle().' Recruitment Project',
            'approval_date' => fake()->dateTimeBetween('-6 months', 'now'),
            'expiry_date' => fake()->dateTimeBetween('+1 month', '+12 months'),
            'currency' => 'AED',
            'total_quota' => 20,
            'status' => 'active',
            'terms_and_conditions' => 'Standard foreign employment agreement with medical and transport.',
            'notes' => fake()->optional()->sentence(),
            'created_by' => User::factory(),
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'expired',
            'expiry_date' => fake()->dateTimeBetween('-2 months', '-1 day'),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }

    public function expiringSoon(int $days = 15): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Demand::STATUS_ACTIVE,
            'expiry_date' => now()->addDays($days),
        ]);
    }

    public function forCompany(Company $company): static
    {
        return $this->state(fn (array $attributes) => [
            'company_id' => $company->id,
            'country_id' => $company->country_id,
        ]);
    }
}
