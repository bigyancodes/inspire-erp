<?php

namespace Database\Factories;

use App\Models\Candidate;
use App\Models\CandidateProcessing;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CandidateProcessing>
 */
class CandidateProcessingFactory extends Factory
{
    protected $model = CandidateProcessing::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'candidate_id' => Candidate::factory(),
            'medical_center' => fake()->randomElement(['GAMCA Medical Center', 'MediCare Diagnostic Kathmandu', 'Star Clinic Diagnostic']),
            'medical_date' => fake()->dateTimeBetween('-3 months', '-1 month'),
            'medical_expiry_date' => fake()->dateTimeBetween('+3 months', '+6 months'),
            'medical_report_number' => 'MED-'.fake()->numerify('######'),
            'medical_status' => CandidateProcessing::MED_PENDING,
            'medical_notes' => null,

            'mol_reference' => null,
            'mol_submission_date' => null,
            'mol_approval_date' => null,
            'mol_expiry_date' => null,
            'mol_status' => CandidateProcessing::MOL_PENDING,
            'mol_notes' => null,

            'visa_number' => null,
            'visa_type' => 'Employment Visa',
            'visa_application_date' => null,
            'visa_issue_date' => null,
            'visa_expiry_date' => null,
            'visa_status' => CandidateProcessing::VISA_PENDING,
            'visa_notes' => null,

            'feims_sticker_number' => null,
            'insurance_policy_number' => null,
            'insurance_expiry_date' => null,
            'welfare_deposit_receipt' => null,
            'labour_approval_date' => null,
            'labour_status' => CandidateProcessing::LABOUR_PENDING,
            'labour_notes' => null,

            'airline_name' => null,
            'flight_number' => null,
            'ticket_pnr' => null,
            'flight_date' => null,
            'departure_time' => null,
            'departure_airport' => 'KTM - Tribhuvan International Airport',
            'transit_airport' => null,
            'destination_airport' => null,
            'deployment_status' => CandidateProcessing::DEP_PENDING,
            'deployment_date' => null,
            'deployment_notes' => null,

            'current_stage' => CandidateProcessing::STAGE_MEDICAL,
            'updated_by' => User::factory(),
        ];
    }

    public function medicalFit(): static
    {
        return $this->state(fn (array $attributes) => [
            'medical_status' => CandidateProcessing::MED_FIT,
            'current_stage' => CandidateProcessing::STAGE_MOL,
        ]);
    }

    public function molApproved(): static
    {
        return $this->state(fn (array $attributes) => [
            'medical_status' => CandidateProcessing::MED_FIT,
            'mol_reference' => 'MOL-'.fake()->numerify('########'),
            'mol_submission_date' => now()->subWeeks(3),
            'mol_approval_date' => now()->subWeeks(2),
            'mol_status' => CandidateProcessing::MOL_APPROVED,
            'current_stage' => CandidateProcessing::STAGE_VISA,
        ]);
    }

    public function visaReceived(): static
    {
        return $this->state(fn (array $attributes) => [
            'medical_status' => CandidateProcessing::MED_FIT,
            'mol_status' => CandidateProcessing::MOL_APPROVED,
            'visa_number' => 'VSA-'.fake()->numerify('########'),
            'visa_application_date' => now()->subWeeks(2),
            'visa_issue_date' => now()->subDays(5),
            'visa_expiry_date' => now()->addMonths(3),
            'visa_status' => CandidateProcessing::VISA_RECEIVED,
            'current_stage' => CandidateProcessing::STAGE_LABOUR,
        ]);
    }

    public function labourApproved(): static
    {
        return $this->state(fn (array $attributes) => [
            'medical_status' => CandidateProcessing::MED_FIT,
            'mol_status' => CandidateProcessing::MOL_APPROVED,
            'visa_status' => CandidateProcessing::VISA_RECEIVED,
            'feims_sticker_number' => 'FEIMS-'.fake()->numerify('########'),
            'insurance_policy_number' => 'INS-'.fake()->numerify('########'),
            'insurance_expiry_date' => now()->addYears(2),
            'welfare_deposit_receipt' => 'WF-'.fake()->numerify('######'),
            'labour_approval_date' => now()->subDays(2),
            'labour_status' => CandidateProcessing::LABOUR_APPROVED,
            'current_stage' => CandidateProcessing::STAGE_DEPLOYMENT,
        ]);
    }

    public function deployed(): static
    {
        return $this->state(fn (array $attributes) => [
            'medical_status' => CandidateProcessing::MED_FIT,
            'mol_status' => CandidateProcessing::MOL_APPROVED,
            'visa_status' => CandidateProcessing::VISA_RECEIVED,
            'labour_status' => CandidateProcessing::LABOUR_APPROVED,
            'airline_name' => 'FlyDubai',
            'flight_number' => 'FZ-576',
            'ticket_pnr' => strtoupper(fake()->lexify('??????')),
            'flight_date' => now()->subDay(),
            'departure_time' => '23:30:00',
            'departure_airport' => 'KTM - Tribhuvan International Airport',
            'destination_airport' => 'DXB - Dubai International Airport',
            'deployment_status' => CandidateProcessing::DEP_DEPARTED,
            'deployment_date' => now()->subDay(),
            'current_stage' => CandidateProcessing::STAGE_COMPLETED,
        ]);
    }
}
