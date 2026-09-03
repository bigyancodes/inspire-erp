<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Country>
 */
class CountryFactory extends Factory
{
    protected $model = Country::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->country(),
            'iso_code' => strtoupper(fake()->unique()->lexify('???')),
            'dial_code' => '+'.fake()->numberBetween(10, 999),
            'currency_code' => strtoupper(fake()->lexify('???')),
            'currency_symbol' => fake()->randomElement(['$', '€', '£', '¥', 'SAR', 'AED', 'RM']),
            'status' => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}
