<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\Demand;
use App\Models\DemandJob;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Candidate>
 */
class CandidateFactory extends Factory
{
    protected $model = Candidate::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender = fake()->randomElement(['male', 'female']);
        $firstName = fake()->firstName($gender);
        $lastName = fake()->lastName();

        return [
            'candidate_code' => 'CND-'.date('Y').'-'.fake()->unique()->numberBetween(1000, 9999),
            'first_name' => $firstName,
            'middle_name' => fake()->optional(0.3)->firstName($gender),
            'last_name' => $lastName,
            'gender' => $gender,
            'date_of_birth' => fake()->dateTimeBetween('-40 years', '-20 years'),
            'passport_number' => strtoupper(fake()->unique()->regexify('[A-Z]{2}[0-9]{7}')),
            'passport_issue_date' => fake()->dateTimeBetween('-3 years', '-1 year'),
            'passport_expiry_date' => fake()->dateTimeBetween('+3 years', '+7 years'),
            'passport_issue_place' => fake()->city(),
            'phone' => fake()->phoneNumber(),
            'alt_phone' => fake()->optional(0.5)->phoneNumber(),
            'email' => fake()->optional(0.7)->safeEmail(),
            'district' => fake()->city(),
            'province' => 'Bagmati',
            'address' => fake()->address(),
            'experience_type' => fake()->randomElement(['fresher', 'returnee']),
            'experience_details' => fake()->optional(0.4)->sentence(),
            'medical_status' => fake()->randomElement(['pending', 'fit', 'unfit']),
            'status' => 'registered',
            'demand_id' => null,
            'demand_job_id' => null,
            'pro_id' => null,
            'created_by' => null,
            'notes' => fake()->optional(0.3)->sentence(),
            'agreed_amount' => fake()->randomElement([80000, 100000, 120000, 150000]),
            'discount_amount' => fake()->randomElement([0, 0, 5000, 10000]),
        ];
    }

    public function withAssignment(?Demand $demand = null, ?DemandJob $demandJob = null): static
    {
        return $this->state(function (array $attributes) use ($demand, $demandJob) {
            $dem = $demand ?? Demand::factory()->create();
            $job = $demandJob ?? DemandJob::factory()->create(['demand_id' => $dem->id]);

            return [
                'demand_id' => $dem->id,
                'demand_job_id' => $job->id,
            ];
        });
    }

    public function withPro(?User $user = null): static
    {
        return $this->state(fn (array $attributes) => [
            'pro_id' => $user?->id ?? User::factory()->create(['role' => User::ROLE_PRO]),
        ]);
    }

    public function shortlisted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Candidate::STATUS_SHORTLISTED,
        ]);
    }

    public function interview(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Candidate::STATUS_INTERVIEW,
        ]);
    }

    public function selected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Candidate::STATUS_SELECTED,
        ]);
    }

    public function visaApplied(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Candidate::STATUS_VISA_APPLIED,
        ]);
    }

    public function visaReceived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Candidate::STATUS_VISA_RECEIVED,
        ]);
    }

    public function deployed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Candidate::STATUS_DEPLOYED,
        ]);
    }

    public function fit(): static
    {
        return $this->state(fn (array $attributes) => [
            'medical_status' => Candidate::MEDICAL_FIT,
        ]);
    }

    public function unfit(): static
    {
        return $this->state(fn (array $attributes) => [
            'medical_status' => Candidate::MEDICAL_UNFIT,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Candidate::STATUS_REJECTED,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Candidate::STATUS_CANCELLED,
        ]);
    }

    public function passportExpiringSoon(int $months = 3): static
    {
        return $this->state(fn (array $attributes) => [
            'passport_expiry_date' => now()->addMonths($months),
        ]);
    }

    public function passportExpired(): static
    {
        return $this->state(fn (array $attributes) => [
            'passport_expiry_date' => now()->subMonth(),
        ]);
    }
}
