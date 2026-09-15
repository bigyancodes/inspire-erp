<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\Company;
use App\Models\Country;
use App\Models\Demand;
use App\Models\DemandJob;
use App\Models\DocumentType;
use App\Models\JobCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CandidateTest extends TestCase
{
    use RefreshDatabase;

    protected User $superuser;

    protected User $headUser;

    protected User $receptionist;

    protected User $proUser;

    protected User $docUser;

    protected User $accountant;

    protected Demand $demand;

    protected DemandJob $demandJob;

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

        $this->receptionist = User::factory()->create([
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
        ]);

        $this->proUser = User::factory()->create([
            'role' => User::ROLE_PRO,
            'status' => 'active',
        ]);

        $this->docUser = User::factory()->create([
            'role' => User::ROLE_DOCUMENTATION,
            'status' => 'active',
        ]);

        $this->accountant = User::factory()->create([
            'role' => User::ROLE_ACCOUNT,
            'status' => 'active',
        ]);

        $country = Country::factory()->create([
            'name' => 'United Arab Emirates',
            'iso_code' => 'AE',
            'currency_code' => 'AED',
            'status' => 'active',
        ]);

        $company = Company::factory()->create([
            'country_id' => $country->id,
            'status' => 'active',
        ]);

        $this->demand = Demand::factory()->create([
            'company_id' => $company->id,
            'country_id' => $country->id,
            'lot_number' => '449102',
            'status' => 'active',
        ]);

        $cat = JobCategory::factory()->create([
            'name' => 'Carpentry',
            'status' => 'active',
        ]);

        $this->demandJob = DemandJob::factory()->create([
            'demand_id' => $this->demand->id,
            'job_category_id' => $cat->id,
            'job_title' => 'Shuttering Carpenter',
            'quota' => 10,
            'status' => 'active',
        ]);
    }

    public function test_authenticated_staff_can_view_candidates_index(): void
    {
        Candidate::factory()->count(3)->create();

        $response = $this->actingAs($this->receptionist)->get(route('candidates.index'));

        $response->assertOk();
        $response->assertViewIs('candidates.index');
        $response->assertSee('Candidate Management');
        $response->assertSee('Total Candidates');
    }

    public function test_receptionist_pro_and_doc_can_view_candidate_create_page(): void
    {
        $response = $this->actingAs($this->receptionist)->get(route('candidates.create'));
        $response->assertOk();
        $response->assertViewIs('candidates.create');
        $response->assertSee('Register New Candidate');

        $proResponse = $this->actingAs($this->proUser)->get(route('candidates.create'));
        $proResponse->assertOk();

        $docResponse = $this->actingAs($this->docUser)->get(route('candidates.create'));
        $docResponse->assertOk();
    }

    public function test_unauthorized_roles_cannot_access_candidate_create_page(): void
    {
        $response = $this->actingAs($this->accountant)->get(route('candidates.create'));
        $response->assertForbidden();
    }

    public function test_can_register_new_candidate_with_auto_generated_code_and_uppercase_passport(): void
    {
        $payload = [
            'first_name' => 'Suman',
            'middle_name' => 'Kumar',
            'last_name' => 'Shrestha',
            'gender' => 'male',
            'date_of_birth' => '1998-05-15',
            'passport_number' => 'pa1234567', // lowercase input to test normalization
            'passport_issue_date' => '2023-01-10',
            'passport_expiry_date' => '2033-01-09',
            'passport_issue_place' => 'Kathmandu',
            'phone' => '+977-9801122334',
            'email' => 'suman@example.com',
            'district' => 'Kathmandu',
            'province' => 'Bagmati',
            'address' => 'Baneshwor-10',
            'experience_type' => 'fresher',
            'experience_details' => 'Graduated secondary school, basic English and carpentry training',
            'medical_status' => 'pending',
            'status' => 'registered',
            'demand_id' => $this->demand->id,
            'demand_job_id' => $this->demandJob->id,
            'pro_id' => $this->proUser->id,
            'notes' => 'Registered walk-in candidate.',
        ];

        $response = $this->actingAs($this->receptionist)->post(route('candidates.store'), $payload);

        $this->assertDatabaseHas('candidates', [
            'first_name' => 'Suman',
            'last_name' => 'Shrestha',
            'passport_number' => 'PA1234567', // normalized to uppercase
            'created_by' => $this->receptionist->id,
        ]);

        $candidate = Candidate::where('passport_number', 'PA1234567')->first();
        $this->assertNotNull($candidate);
        $this->assertStringStartsWith('CND-'.date('Y').'-', $candidate->candidate_code);
        $this->assertEquals('Suman Kumar Shrestha', $candidate->full_name);

        $response->assertRedirect(route('candidates.show', $candidate));
    }

    public function test_receptionist_can_register_candidate_without_phone_number(): void
    {
        $payload = [
            'first_name' => 'Surya',
            'middle_name' => 'Narayan',
            'last_name' => 'Mandal',
            'gender' => 'male',
            'date_of_birth' => '2000-04-02',
            'passport_number' => '11020768',
            'passport_issue_date' => '2018-07-29',
            'passport_expiry_date' => '2028-07-28',
            'passport_issue_place' => 'Mofa',
            'phone' => null,
            'experience_type' => 'fresher',
            'medical_status' => 'pending',
            'status' => 'registered',
        ];

        $response = $this->actingAs($this->receptionist)->post(route('candidates.store'), $payload);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('candidates', [
            'first_name' => 'Surya',
            'last_name' => 'Mandal',
            'passport_number' => '11020768',
            'phone' => null,
        ]);
    }

    public function test_registration_fails_on_duplicate_passport_number(): void
    {
        Candidate::factory()->create([
            'passport_number' => 'PA9998888',
        ]);

        $payload = [
            'first_name' => 'New',
            'last_name' => 'Candidate',
            'gender' => 'male',
            'passport_number' => 'pa9998888', // Duplicate (case-insensitive)
            'phone' => '+977-9800000099',
            'experience_type' => 'fresher',
            'medical_status' => 'pending',
            'status' => 'registered',
        ];

        $response = $this->actingAs($this->receptionist)->post(route('candidates.store'), $payload);

        $response->assertSessionHasErrors('passport_number');
    }

    public function test_ajax_check_passport_endpoint_detects_existing_and_non_existing(): void
    {
        $candidate = Candidate::factory()->create([
            'first_name' => 'Hari',
            'last_name' => 'Khadka',
            'passport_number' => 'PA7776666',
        ]);

        // Query existing passport
        $response = $this->actingAs($this->receptionist)
            ->getJson(route('candidates.check-passport', ['passport' => 'pa7776666']));

        $response->assertOk();
        $response->assertJson([
            'exists' => true,
            'candidate' => [
                'id' => $candidate->id,
                'passport' => 'PA7776666',
                'name' => 'Hari Khadka',
            ],
        ]);

        // Query non-existent passport
        $nonExistentResponse = $this->actingAs($this->receptionist)
            ->getJson(route('candidates.check-passport', ['passport' => 'UNKNOWN123']));

        $nonExistentResponse->assertOk();
        $nonExistentResponse->assertJson(['exists' => false]);
    }

    public function test_can_view_candidate_dossier_show_page(): void
    {
        $candidate = Candidate::factory()->create([
            'demand_id' => $this->demand->id,
            'demand_job_id' => $this->demandJob->id,
            'pro_id' => $this->proUser->id,
            'created_by' => $this->receptionist->id,
        ]);

        $response = $this->actingAs($this->docUser)->get(route('candidates.show', $candidate));

        $response->assertOk();
        $response->assertViewIs('candidates.show');
        $response->assertSee($candidate->full_name);
        $response->assertSee($candidate->passport_number);
        $response->assertSee('Lot #449102');
    }

    public function test_authorized_user_can_update_candidate_details(): void
    {
        $candidate = Candidate::factory()->create([
            'first_name' => 'OldName',
            'passport_number' => 'PA1122334',
        ]);

        $updateData = [
            'first_name' => 'UpdatedName',
            'last_name' => $candidate->last_name,
            'gender' => 'male',
            'passport_number' => 'PA1122334', // keeping same passport
            'phone' => '+977-9899887766',
            'experience_type' => 'returnee',
            'experience_details' => 'Updated 4 years experience in Dubai',
            'medical_status' => 'fit',
            'status' => 'shortlisted',
        ];

        $response = $this->actingAs($this->proUser)->put(route('candidates.update', $candidate), $updateData);

        $response->assertRedirect(route('candidates.show', $candidate));
        $this->assertDatabaseHas('candidates', [
            'id' => $candidate->id,
            'first_name' => 'UpdatedName',
            'medical_status' => 'fit',
            'status' => 'shortlisted',
        ]);
    }

    public function test_can_assign_candidate_to_demand_lot_and_trade_job(): void
    {
        $candidate = Candidate::factory()->create([
            'demand_id' => null,
            'demand_job_id' => null,
        ]);

        $response = $this->actingAs($this->proUser)->post(route('candidates.assign-demand', $candidate), [
            'demand_id' => $this->demand->id,
            'demand_job_id' => $this->demandJob->id,
            'pro_id' => $this->proUser->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('candidates', [
            'id' => $candidate->id,
            'demand_id' => $this->demand->id,
            'demand_job_id' => $this->demandJob->id,
            'pro_id' => $this->proUser->id,
        ]);
    }

    public function test_can_update_candidate_lifecycle_status(): void
    {
        $candidate = Candidate::factory()->create([
            'status' => Candidate::STATUS_REGISTERED,
        ]);

        $response = $this->actingAs($this->proUser)->post(route('candidates.update-status', $candidate), [
            'status' => Candidate::STATUS_SELECTED,
            'notes' => 'Passed trade interview successfully.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('candidates', [
            'id' => $candidate->id,
            'status' => Candidate::STATUS_SELECTED,
        ]);
    }

    public function test_only_head_and_superuser_can_delete_candidate(): void
    {
        $candidate = Candidate::factory()->create();

        // Receptionist cannot delete
        $deniedResponse = $this->actingAs($this->receptionist)->delete(route('candidates.destroy', $candidate));
        $deniedResponse->assertForbidden();

        // Head can delete
        $allowedResponse = $this->actingAs($this->headUser)->delete(route('candidates.destroy', $candidate));
        $allowedResponse->assertRedirect(route('candidates.index'));

        $this->assertSoftDeleted('candidates', [
            'id' => $candidate->id,
        ]);
    }

    public function test_candidate_search_and_filters_work(): void
    {
        $c1 = Candidate::factory()->create([
            'first_name' => 'UniqueNameXYZ',
            'passport_number' => 'PA9991111',
            'status' => Candidate::STATUS_REGISTERED,
            'medical_status' => Candidate::MEDICAL_PENDING,
        ]);

        $c2 = Candidate::factory()->create([
            'first_name' => 'OtherPerson',
            'passport_number' => 'PA9992222',
            'status' => Candidate::STATUS_DEPLOYED,
            'medical_status' => Candidate::MEDICAL_FIT,
        ]);

        // Search by query term
        $response = $this->actingAs($this->receptionist)->get(route('candidates.index', ['q' => 'UniqueNameXYZ']));
        $response->assertOk();
        $response->assertSee('UniqueNameXYZ');
        $response->assertDontSee('OtherPerson');

        // Filter by status
        $statusResponse = $this->actingAs($this->receptionist)->get(route('candidates.index', ['status' => 'deployed']));
        $statusResponse->assertOk();
        $statusResponse->assertSee('OtherPerson');
        $statusResponse->assertDontSee('UniqueNameXYZ');
    }

    public function test_documentation_staff_can_register_candidate_with_auto_attached_passport_document(): void
    {
        Storage::fake('local');
        $passportType = DocumentType::factory()->create([
            'code' => 'passport',
            'name' => 'Original Passport',
            'status' => 'active',
        ]);

        $file = UploadedFile::fake()->create('passport_scan.jpg', 500, 'image/jpeg');

        $payload = [
            'first_name' => 'Ramesh',
            'last_name' => 'Tamang',
            'gender' => 'male',
            'date_of_birth' => '1995-03-20',
            'passport_number' => 'PA9876543',
            'passport_expiry_date' => '2035-03-19',
            'phone' => '+977-9841234567',
            'experience_type' => 'fresher',
            'medical_status' => 'pending',
            'status' => 'registered',
            'passport_document' => $file,
        ];

        $response = $this->actingAs($this->docUser)->post(route('candidates.store'), $payload);

        $candidate = Candidate::where('passport_number', 'PA9876543')->first();
        $this->assertNotNull($candidate);
        $response->assertRedirect(route('candidates.show', $candidate));

        // Verify document was auto-attached
        $this->assertDatabaseHas('candidate_documents', [
            'candidate_id' => $candidate->id,
            'document_type_id' => $passportType->id,
            'is_current' => true,
            'verification_status' => 'pending',
            'uploaded_by' => $this->docUser->id,
        ]);
    }

    public function test_candidate_create_view_accepts_preselected_demand_and_trade(): void
    {
        $response = $this->actingAs($this->receptionist)->get(route('candidates.create', [
            'demand_id' => $this->demand->id,
            'demand_job_id' => $this->demandJob->id,
        ]));

        $response->assertOk();
        $response->assertViewHas('selectedDemandId', (string) $this->demand->id);
        $response->assertViewHas('selectedJobId', (string) $this->demandJob->id);
        $response->assertSee('Direct Employer Enrollment');
        $response->assertSee('Lot #'.$this->demand->lot_number);
    }

    public function test_candidate_registered_under_demand_appears_in_company_and_demand_dossiers(): void
    {
        $candidate = Candidate::factory()->create([
            'demand_id' => $this->demand->id,
            'demand_job_id' => $this->demandJob->id,
            'first_name' => 'Bikash',
            'middle_name' => null,
            'last_name' => 'Thapa',
            'passport_number' => 'PA7788990',
            'status' => Candidate::STATUS_REGISTERED,
        ]);

        // Demand Dossier
        $demandResponse = $this->actingAs($this->headUser)->get(route('demands.show', $this->demand));
        $demandResponse->assertOk();
        $demandResponse->assertSee('Bikash Thapa');
        $demandResponse->assertSee('PA7788990');
        $demandResponse->assertSee($this->demandJob->job_title);

        // Company Dossier
        $companyResponse = $this->actingAs($this->headUser)->get(route('companies.show', $this->demand->company));
        $companyResponse->assertOk();
        $companyResponse->assertSee('Bikash Thapa');
        $companyResponse->assertSee('PA7788990');
        $companyResponse->assertSee('Lot #'.$this->demand->lot_number);
        $companyResponse->assertSee('Candidate Roster');
    }
}
