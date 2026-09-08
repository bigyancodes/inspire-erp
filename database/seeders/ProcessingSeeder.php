<?php

namespace Database\Seeders;

use App\Models\Candidate;
use App\Models\CandidateProcessing;
use App\Models\PassportMovement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ProcessingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $docOfficer = User::where('role', User::ROLE_DOCUMENTATION)->first() ?? User::first();
        $reception = User::where('role', User::ROLE_RECEPTION)->first() ?? User::first();

        // 1. Bikash Thapa (Selected)
        $c1 = Candidate::where('candidate_code', 'CND-2026-0001')->first();
        if ($c1) {
            CandidateProcessing::updateOrCreate(
                ['candidate_id' => $c1->id],
                [
                    'medical_center' => 'GAMCA Medical Center, Balkhu',
                    'medical_date' => Carbon::now()->subWeeks(3),
                    'medical_expiry_date' => Carbon::now()->addMonths(5),
                    'medical_report_number' => 'MED-GAMCA-849102',
                    'medical_status' => CandidateProcessing::MED_FIT,
                    'medical_notes' => 'Medically fit for construction carpentry in UAE.',
                    'mol_reference' => 'UAE-MOL-7788991',
                    'mol_submission_date' => Carbon::now()->subWeeks(2),
                    'mol_approval_date' => Carbon::now()->subWeek(),
                    'mol_expiry_date' => Carbon::now()->addMonths(2),
                    'mol_status' => CandidateProcessing::MOL_APPROVED,
                    'mol_notes' => 'Work permit quota allocated under Al Habtoor lot.',
                    'visa_status' => CandidateProcessing::VISA_PENDING,
                    'current_stage' => CandidateProcessing::STAGE_VISA,
                    'updated_by' => $docOfficer?->id,
                ]
            );

            PassportMovement::firstOrCreate(
                ['candidate_id' => $c1->id, 'from_location' => PassportMovement::LOC_RECEPTION_SAFE],
                [
                    'movement_date' => Carbon::now()->subWeeks(3),
                    'to_location' => PassportMovement::LOC_DOCUMENTATION_DESK,
                    'handled_by' => $reception?->id ?? $docOfficer->id,
                    'receiver_name' => $docOfficer?->name,
                    'purpose' => 'Received from candidate at reception and transferred to documentation desk.',
                ]
            );

            PassportMovement::firstOrCreate(
                ['candidate_id' => $c1->id, 'from_location' => PassportMovement::LOC_DOCUMENTATION_DESK],
                [
                    'movement_date' => Carbon::now()->subWeeks(2),
                    'to_location' => PassportMovement::LOC_MEDICAL_CLINIC,
                    'handled_by' => $docOfficer?->id,
                    'receiver_name' => 'GAMCA Clinic Staff',
                    'purpose' => 'Passport submitted for biometric verification during GAMCA medical test.',
                ]
            );
        }

        // 2. Ramesh Chaudhary (Visa Applied)
        $c2 = Candidate::where('candidate_code', 'CND-2026-0002')->first();
        if ($c2) {
            CandidateProcessing::updateOrCreate(
                ['candidate_id' => $c2->id],
                [
                    'medical_center' => 'GAMCA Medical Center, Balkhu',
                    'medical_date' => Carbon::now()->subWeeks(4),
                    'medical_expiry_date' => Carbon::now()->addMonths(5),
                    'medical_report_number' => 'MED-GAMCA-911452',
                    'medical_status' => CandidateProcessing::MED_FIT,
                    'mol_reference' => 'UAE-MOL-6677882',
                    'mol_submission_date' => Carbon::now()->subWeeks(3),
                    'mol_approval_date' => Carbon::now()->subWeeks(2),
                    'mol_status' => CandidateProcessing::MOL_APPROVED,
                    'visa_number' => 'APP-DXB-998812',
                    'visa_type' => 'Employment Visa',
                    'visa_application_date' => Carbon::now()->subDays(5),
                    'visa_status' => CandidateProcessing::VISA_APPLIED,
                    'visa_notes' => 'Visa application submitted to Dubai Immigration online system.',
                    'current_stage' => CandidateProcessing::STAGE_VISA,
                    'updated_by' => $docOfficer?->id,
                ]
            );

            PassportMovement::firstOrCreate(
                ['candidate_id' => $c2->id, 'to_location' => PassportMovement::LOC_DOCUMENTATION_DESK],
                [
                    'movement_date' => Carbon::now()->subWeeks(2),
                    'from_location' => PassportMovement::LOC_RECEPTION_SAFE,
                    'handled_by' => $docOfficer?->id,
                    'purpose' => 'In documentation safe pending visa stamping.',
                ]
            );
        }

        // 3. Dipak Karki (Visa Received)
        $c3 = Candidate::where('candidate_code', 'CND-2026-0003')->first();
        if ($c3) {
            CandidateProcessing::updateOrCreate(
                ['candidate_id' => $c3->id],
                [
                    'medical_center' => 'MediCare International Clinic',
                    'medical_date' => Carbon::now()->subMonths(1),
                    'medical_expiry_date' => Carbon::now()->addMonths(5),
                    'medical_report_number' => 'MED-KSA-782390',
                    'medical_status' => CandidateProcessing::MED_FIT,
                    'mol_reference' => 'KSA-QIWA-301284',
                    'mol_submission_date' => Carbon::now()->subWeeks(3),
                    'mol_approval_date' => Carbon::now()->subWeeks(2),
                    'mol_status' => CandidateProcessing::MOL_APPROVED,
                    'visa_number' => 'KSA-VSA-994821',
                    'visa_type' => 'Work Visa',
                    'visa_application_date' => Carbon::now()->subWeeks(2),
                    'visa_issue_date' => Carbon::now()->subDays(4),
                    'visa_expiry_date' => Carbon::now()->addMonths(3),
                    'visa_status' => CandidateProcessing::VISA_RECEIVED,
                    'feims_sticker_number' => 'FEIMS-2026-00912',
                    'insurance_policy_number' => 'NLIC-FOR-884910',
                    'insurance_expiry_date' => Carbon::now()->addYears(2),
                    'welfare_deposit_receipt' => 'WF-KTM-29401',
                    'labour_approval_date' => Carbon::now()->subDays(2),
                    'labour_status' => CandidateProcessing::LABOUR_APPROVED,
                    'deployment_status' => CandidateProcessing::DEP_TICKET_ISSUED,
                    'airline_name' => 'Saudia Airlines',
                    'flight_number' => 'SV-789',
                    'ticket_pnr' => 'K7X8P9',
                    'flight_date' => Carbon::now()->addDays(4),
                    'departure_time' => '14:15:00',
                    'departure_airport' => 'KTM - Tribhuvan International Airport',
                    'destination_airport' => 'RUH - King Khalid International, Riyadh',
                    'current_stage' => CandidateProcessing::STAGE_DEPLOYMENT,
                    'updated_by' => $docOfficer?->id,
                ]
            );

            PassportMovement::firstOrCreate(
                ['candidate_id' => $c3->id, 'to_location' => PassportMovement::LOC_LABOUR_OFFICE],
                [
                    'movement_date' => Carbon::now()->subDays(3),
                    'from_location' => PassportMovement::LOC_DOCUMENTATION_DESK,
                    'handled_by' => $docOfficer?->id,
                    'purpose' => 'Taken to Tahachal Labour Office for final government sticker verification.',
                ]
            );

            PassportMovement::firstOrCreate(
                ['candidate_id' => $c3->id, 'from_location' => PassportMovement::LOC_LABOUR_OFFICE],
                [
                    'movement_date' => Carbon::now()->subDays(2),
                    'to_location' => PassportMovement::LOC_DOCUMENTATION_DESK,
                    'handled_by' => $docOfficer?->id,
                    'purpose' => 'Returned from Labour Office with FEIMS approval sticker attached.',
                ]
            );
        }
    }
}
