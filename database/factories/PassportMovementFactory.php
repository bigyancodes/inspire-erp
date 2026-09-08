<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\PassportMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PassportMovement>
 */
class PassportMovementFactory extends Factory
{
    protected $model = PassportMovement::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'candidate_id' => Candidate::factory(),
            'movement_date' => fake()->dateTimeBetween('-1 month', 'now'),
            'from_location' => PassportMovement::LOC_RECEPTION_SAFE,
            'to_location' => PassportMovement::LOC_DOCUMENTATION_DESK,
            'handled_by' => User::factory(),
            'receiver_name' => fake()->name(),
            'purpose' => 'Transfer passport for document verification and visa processing',
            'remarks' => fake()->optional()->sentence(),
        ];
    }
}
