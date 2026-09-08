<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\CandidateProcessing;
use App\Models\Demand;
use App\Models\DemandJob;
use App\Models\JobCategory;
use App\Models\PassportMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateProcessingTest extends TestCase
{
    use RefreshDatabase;

    protected User $superuser;

    protected User $headUser;

    protected User $docUser;

    protected User $receptionist;

    protected User $accountant;

    protected Candidate $candidate;

    protected Demand $demand;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superuser = User::factory()->create([
            'role' => User::ROLE_SUPERUSER,
            'status' => 'active',
        ]);

        $this->headUser = User::factory()->create([
            'role' => User::ROLE_HEAD,
            'status' => 'active',
        ]);

        $this->docUser = User::factory()->create([
            'role' => User::ROLE_DOCUMENTATION,
            'status' => 'active',
        ]);

        $this->receptionist = User::factory()->create([
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
        ]);

        $this->accountant = User::factory()->create([
            'role' => User::ROLE_ACCOUNT,
            'status' => 'active',
        ]);

        $this->demand = Demand::factory()->create([
            'status' => Demand::STATUS_ACTIVE,
        ]);

        $jobCategory = JobCategory::factory()->create();
        $demandJob = DemandJob::factory()->create([
            'demand_id' => $this->demand->id,
            'job_category_id' => $jobCategory->id,
        ]);

        $this->candidate = Candidate::factory()->create([
            'demand_id' => $this->demand->id,
            'demand_job_id' => $demandJob->id,
            'status' => Candidate::STATUS_SELECTED,
        ]);
    }

    public function test_pipeline_dashboard_accessible_to_operational_roles(): void
    {
        // Operational roles: documentation, head, superuser, reception
        $response = $this->actingAs($this->docUser)->get(route('processing.index'));
        $response->assertOk();
        $response->assertSee('Processing Pipeline');
        $response->assertSee($this->candidate->full_name);

        $this->actingAs($this->superuser)->get(route('processing.index'))->assertOk();
        $this->actingAs($this->headUser)->get(route('processing.index'))->assertOk();
        $this->actingAs($this->receptionist)->get(route('processing.index'))->assertOk();

        // Non-operational role (accountant) blocked from processing pipeline
        $this->actingAs($this->accountant)->get(route('processing.index'))->assertForbidden();
    }

    public function test_candidate_processing_dossier_accessible_and_creates_record_if_absent(): void
    {
        $this->assertDatabaseMissing('candidate_processings', [
            'candidate_id' => $this->candidate->id,
        ]);

        $response = $this->actingAs($this->docUser)->get(route('processing.show', $this->candidate));
        $response->assertOk();
        $response->assertSee($this->candidate->full_name);
        $response->assertSee('Medical Screening');

        // Processing record should now be initialized
        $this->assertDatabaseHas('candidate_processings', [
            'candidate_id' => $this->candidate->id,
            'current_stage' => CandidateProcessing::STAGE_MEDICAL,
        ]);
    }

    public function test_medical_screening_update_succeeds_and_syncs_candidate_medical_status(): void
    {
        $response = $this->actingAs($this->docUser)->post(route('processing.medical', $this->candidate), [
            'medical_center' => 'GAMCA Diagnostic Center',
            'medical_date' => '2026-09-10',
            'medical_expiry_date' => '2026-11-10',
            'medical_report_number' => 'GAM-2026-8812',
            'medical_status' => 'fit',
            'medical_notes' => 'Cleared with normal chest x-ray and blood tests.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('candidate_processings', [
            'candidate_id' => $this->candidate->id,
            'medical_center' => 'GAMCA Diagnostic Center',
            'medical_status' => 'fit',
            'current_stage' => CandidateProcessing::STAGE_MOL,
        ]);

        // Candidate model medical_status must be synchronized
        $this->assertEquals('fit', $this->candidate->fresh()->medical_status);
    }

    public function test_medical_screening_unfit_does_not_advance_stage(): void
    {
        $response = $this->actingAs($this->docUser)->post(route('processing.medical', $this->candidate), [
            'medical_center' => 'GAMCA Diagnostic Center',
            'medical_date' => '2026-09-10',
            'medical_status' => 'unfit',
            'medical_notes' => 'Candidate failed vision and cardiovascular test.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('candidate_processings', [
            'candidate_id' => $this->candidate->id,
            'medical_status' => 'unfit',
            'current_stage' => CandidateProcessing::STAGE_MEDICAL,
        ]);

        $this->assertEquals('unfit', $this->candidate->fresh()->medical_status);
    }

    public function test_mol_calling_permit_update_advances_stage_to_visa(): void
    {
        $processing = $this->candidate->getOrCreateProcessing();
        $processing->update([
            'medical_status' => CandidateProcessing::MED_FIT,
            'current_stage' => CandidateProcessing::STAGE_MOL,
        ]);

        $response = $this->actingAs($this->docUser)->post(route('processing.mol', $this->candidate), [
            'mol_reference' => 'MOL-QAT-99881',
            'mol_submission_date' => '2026-09-12',
            'mol_approval_date' => '2026-09-15',
            'mol_status' => 'approved',
            'mol_notes' => 'Work permit quota calling visa approved.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('candidate_processings', [
            'candidate_id' => $this->candidate->id,
            'mol_reference' => 'MOL-QAT-99881',
            'mol_status' => 'approved',
            'current_stage' => CandidateProcessing::STAGE_VISA,
        ]);
    }

    public function test_visa_endorsement_applied_updates_candidate_status(): void
    {
        $response = $this->actingAs($this->docUser)->post(route('processing.visa', $this->candidate), [
            'visa_number' => 'V-992184',
            'visa_type' => 'Employment Visa',
            'visa_application_date' => '2026-09-16',
            'visa_status' => 'applied',
            'visa_notes' => 'Application submitted to Embassy.',
        ]);

        $response->assertRedirect();
        $this->assertEquals(Candidate::STATUS_VISA_APPLIED, $this->candidate->fresh()->status);
    }

    public function test_visa_endorsement_received_advances_stage_and_updates_candidate_status(): void
    {
        $response = $this->actingAs($this->docUser)->post(route('processing.visa', $this->candidate), [
            'visa_number' => 'V-992184',
            'visa_type' => 'Employment Visa',
            'visa_application_date' => '2026-09-16',
            'visa_issue_date' => '2026-09-18',
            'visa_expiry_date' => '2028-09-18',
            'visa_status' => 'received',
            'visa_notes' => 'Visa stamped successfully.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('candidate_processings', [
            'candidate_id' => $this->candidate->id,
            'visa_status' => 'received',
            'current_stage' => CandidateProcessing::STAGE_LABOUR,
        ]);

        $this->assertEquals(Candidate::STATUS_VISA_RECEIVED, $this->candidate->fresh()->status);
    }

    public function test_labour_clearance_approval_advances_stage_to_deployment(): void
    {
        $processing = $this->candidate->getOrCreateProcessing();
        $processing->update([
            'current_stage' => CandidateProcessing::STAGE_LABOUR,
            'visa_status' => CandidateProcessing::VISA_RECEIVED,
        ]);

        $response = $this->actingAs($this->docUser)->post(route('processing.labour', $this->candidate), [
            'feims_sticker_number' => 'FEIMS-2026-STK-9901',
            'insurance_policy_number' => 'INS-POL-44120',
            'insurance_expiry_date' => '2028-09-18',
            'welfare_deposit_receipt' => 'WLF-88219',
            'labour_approval_date' => '2026-09-20',
            'labour_status' => 'approved',
            'labour_notes' => 'Final Department of Foreign Employment clearance approved.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('candidate_processings', [
            'candidate_id' => $this->candidate->id,
            'feims_sticker_number' => 'FEIMS-2026-STK-9901',
            'labour_status' => 'approved',
            'current_stage' => CandidateProcessing::STAGE_DEPLOYMENT,
        ]);
    }

    public function test_flight_deployment_marks_candidate_deployed_and_stage_completed(): void
    {
        $processing = $this->candidate->getOrCreateProcessing();
        $processing->update([
            'current_stage' => CandidateProcessing::STAGE_DEPLOYMENT,
            'labour_status' => CandidateProcessing::LABOUR_APPROVED,
        ]);

        $response = $this->actingAs($this->docUser)->post(route('processing.deployment', $this->candidate), [
            'airline_name' => 'Qatar Airways',
            'flight_number' => 'QR-653',
            'ticket_pnr' => 'PNR-7789A',
            'flight_date' => '2026-09-25',
            'departure_time' => '21:30',
            'departure_airport' => 'TIA Kathmandu',
            'destination_airport' => 'Hamad Int Airport, Doha',
            'deployment_status' => 'departed',
            'deployment_date' => '2026-09-25',
            'deployment_notes' => 'Candidate departed with airport briefing completed.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('candidate_processings', [
            'candidate_id' => $this->candidate->id,
            'airline_name' => 'Qatar Airways',
            'deployment_status' => 'departed',
            'current_stage' => CandidateProcessing::STAGE_COMPLETED,
        ]);

        // Candidate status updated to deployed
        $this->assertEquals(Candidate::STATUS_DEPLOYED, $this->candidate->fresh()->status);
    }

    public function test_passport_physical_custody_movement_logging(): void
    {
        $response = $this->actingAs($this->docUser)->post(route('processing.passport-movement', $this->candidate), [
            'from_location' => PassportMovement::LOC_RECEPTION_SAFE,
            'to_location' => PassportMovement::LOC_DOCUMENTATION_DESK,
            'receiver_name' => 'John Doe (Documentation Specialist)',
            'purpose' => 'Transferred for calling visa and Embassy submission verification',
            'remarks' => 'Safe log registered in Vault Box #12',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('passport_movements', [
            'candidate_id' => $this->candidate->id,
            'from_location' => PassportMovement::LOC_RECEPTION_SAFE,
            'to_location' => PassportMovement::LOC_DOCUMENTATION_DESK,
            'handled_by' => $this->docUser->id,
            'receiver_name' => 'John Doe (Documentation Specialist)',
        ]);
    }

    public function test_unauthorized_roles_cannot_update_processing_stages(): void
    {
        // Receptionist can view pipeline, but cannot update processing milestones
        $response = $this->actingAs($this->receptionist)->post(route('processing.medical', $this->candidate), [
            'medical_center' => 'Test Clinic',
            'medical_date' => '2026-09-10',
            'medical_status' => 'fit',
        ]);
        $response->assertForbidden();

        // Accountant cannot update processing
        $response = $this->actingAs($this->accountant)->post(route('processing.visa', $this->candidate), [
            'visa_status' => 'received',
        ]);
        $response->assertForbidden();
    }

    public function test_pipeline_dashboard_filtering_by_stage_and_search(): void
    {
        $proc = $this->candidate->getOrCreateProcessing();
        $proc->update(['current_stage' => CandidateProcessing::STAGE_MOL]);

        // Stage filter
        $response = $this->actingAs($this->docUser)->get(route('processing.index', ['stage' => 'mol']));
        $response->assertOk();
        $response->assertSee($this->candidate->full_name);

        $response = $this->actingAs($this->docUser)->get(route('processing.index', ['stage' => 'deployment']));
        $response->assertOk();
        $response->assertDontSee($this->candidate->full_name);

        // Search filter
        $response = $this->actingAs($this->docUser)->get(route('processing.index', ['q' => $this->candidate->candidate_code]));
        $response->assertOk();
        $response->assertSee($this->candidate->full_name);
    }
}
