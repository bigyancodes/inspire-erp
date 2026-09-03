<?php

namespace Tests\Feature;

use App\Models\Country;
use App\Models\DocumentType;
use App\Models\ExpenseCategory;
use App\Models\JobCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected User $superuser;

    protected User $receptionist;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superuser = User::factory()->create([
            'role' => User::ROLE_SUPERUSER,
            'status' => 'active',
        ]);

        $this->receptionist = User::factory()->create([
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
        ]);
    }

    public function test_non_superuser_cannot_access_master_data(): void
    {
        $response = $this->actingAs($this->receptionist)->get('/superuser/countries');
        $response->assertStatus(403);

        $response = $this->actingAs($this->receptionist)->get('/superuser/jobs');
        $response->assertStatus(403);

        $response = $this->actingAs($this->receptionist)->get('/superuser/document-types');
        $response->assertStatus(403);

        $response = $this->actingAs($this->receptionist)->get('/superuser/expense-categories');
        $response->assertStatus(403);
    }

    public function test_superuser_can_view_countries_list(): void
    {
        $country = Country::factory()->create(['name' => 'Saudi Arabia', 'iso_code' => 'SA']);

        $response = $this->actingAs($this->superuser)->get('/superuser/countries');

        $response->assertStatus(200);
        $response->assertSee('Saudi Arabia');
        $response->assertSee('SA');
    }

    public function test_superuser_can_create_country(): void
    {
        $response = $this->actingAs($this->superuser)->post('/superuser/countries', [
            'name' => 'United Arab Emirates',
            'iso_code' => 'ae',
            'dial_code' => '+971',
            'currency_code' => 'aed',
            'currency_symbol' => 'AED',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('superuser.countries.index'));
        $this->assertDatabaseHas('countries', [
            'name' => 'United Arab Emirates',
            'iso_code' => 'AE',
            'currency_code' => 'AED',
            'status' => 'active',
        ]);
    }

    public function test_country_validation_rules_prevent_duplicates(): void
    {
        Country::factory()->create(['name' => 'Qatar', 'iso_code' => 'QA']);

        $response = $this->actingAs($this->superuser)->post('/superuser/countries', [
            'name' => 'Qatar',
            'iso_code' => 'QA',
            'currency_code' => 'QAR',
            'status' => 'active',
        ]);

        $response->assertSessionHasErrors(['name', 'iso_code']);
    }

    public function test_superuser_can_update_country(): void
    {
        $country = Country::factory()->create([
            'name' => 'Kuwait',
            'iso_code' => 'KW',
            'currency_code' => 'KWD',
        ]);

        $response = $this->actingAs($this->superuser)->put("/superuser/countries/{$country->id}", [
            'name' => 'State of Kuwait',
            'iso_code' => 'KW',
            'dial_code' => '+965',
            'currency_code' => 'KWD',
            'currency_symbol' => 'KD',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('superuser.countries.index'));
        $this->assertDatabaseHas('countries', [
            'id' => $country->id,
            'name' => 'State of Kuwait',
            'currency_symbol' => 'KD',
        ]);
    }

    public function test_superuser_can_toggle_country_status(): void
    {
        $country = Country::factory()->create(['status' => 'active']);

        $response = $this->actingAs($this->superuser)->post("/superuser/countries/{$country->id}/toggle-status");
        $response->assertRedirect();
        $this->assertEquals('inactive', $country->fresh()->status);

        $response = $this->actingAs($this->superuser)->post("/superuser/countries/{$country->id}/toggle-status");
        $response->assertRedirect();
        $this->assertEquals('active', $country->fresh()->status);
    }

    public function test_superuser_can_manage_job_categories(): void
    {
        // View list
        $job = JobCategory::factory()->create([
            'name' => 'Heavy Equipment Operator',
            'code' => 'JOB-HEO',
            'skill_level' => JobCategory::SKILL_SKILLED,
        ]);

        $response = $this->actingAs($this->superuser)->get('/superuser/jobs');
        $response->assertStatus(200);
        $response->assertSee('Heavy Equipment Operator');
        $response->assertSee('JOB-HEO');

        // Create
        $response = $this->actingAs($this->superuser)->post('/superuser/jobs', [
            'name' => 'Executive Chef',
            'code' => 'job-chef',
            'skill_level' => JobCategory::SKILL_PROFESSIONAL,
            'status' => 'active',
        ]);

        $response->assertRedirect(route('superuser.jobs.index'));
        $this->assertDatabaseHas('job_categories', [
            'name' => 'Executive Chef',
            'code' => 'JOB-CHEF',
            'skill_level' => JobCategory::SKILL_PROFESSIONAL,
        ]);

        // Update
        $response = $this->actingAs($this->superuser)->put("/superuser/jobs/{$job->id}", [
            'name' => 'Heavy Machine Operator',
            'code' => 'JOB-HEO',
            'skill_level' => JobCategory::SKILL_SKILLED,
            'status' => 'active',
        ]);

        $response->assertRedirect(route('superuser.jobs.index'));
        $this->assertDatabaseHas('job_categories', [
            'id' => $job->id,
            'name' => 'Heavy Machine Operator',
        ]);

        // Toggle status
        $this->actingAs($this->superuser)->post("/superuser/jobs/{$job->id}/toggle-status");
        $this->assertEquals('inactive', $job->fresh()->status);
    }

    public function test_superuser_can_manage_document_types(): void
    {
        // View list
        $doc = DocumentType::factory()->create([
            'name' => 'Original Passport',
            'code' => 'doc_passport',
            'is_required' => true,
        ]);

        $response = $this->actingAs($this->superuser)->get('/superuser/document-types');
        $response->assertStatus(200);
        $response->assertSee('Original Passport');

        // Create
        $response = $this->actingAs($this->superuser)->post('/superuser/document-types', [
            'name' => 'Police Clearance Certificate',
            'code' => 'police_clearance',
            'is_required' => '1',
            'has_expiry' => '1',
            'max_file_size_mb' => 5,
            'allowed_extensions' => 'pdf,jpg,jpeg',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('superuser.document-types.index'));
        $this->assertDatabaseHas('document_types', [
            'name' => 'Police Clearance Certificate',
            'code' => 'police_clearance',
            'is_required' => true,
            'has_expiry' => true,
        ]);

        // Update
        $response = $this->actingAs($this->superuser)->put("/superuser/document-types/{$doc->id}", [
            'name' => 'Valid Original Passport',
            'code' => 'doc_passport',
            'is_required' => '1',
            'has_expiry' => '1',
            'max_file_size_mb' => 10,
            'allowed_extensions' => 'pdf,jpg,png',
            'status' => 'active',
        ]);

        $response->assertRedirect(route('superuser.document-types.index'));
        $this->assertDatabaseHas('document_types', [
            'id' => $doc->id,
            'name' => 'Valid Original Passport',
            'max_file_size_mb' => 10,
        ]);

        // Toggle status
        $this->actingAs($this->superuser)->post("/superuser/document-types/{$doc->id}/toggle-status");
        $this->assertEquals('inactive', $doc->fresh()->status);
    }

    public function test_superuser_can_manage_expense_categories(): void
    {
        // View list
        $exp = ExpenseCategory::factory()->create([
            'name' => 'GAMCA Medical Screening',
            'code' => 'gamca_med',
            'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE,
        ]);

        $response = $this->actingAs($this->superuser)->get('/superuser/expense-categories');
        $response->assertStatus(200);
        $response->assertSee('GAMCA Medical Screening');

        // Create
        $response = $this->actingAs($this->superuser)->post('/superuser/expense-categories', [
            'name' => 'International Flight Ticket',
            'code' => 'flight_ticket',
            'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE,
            'status' => 'active',
        ]);

        $response->assertRedirect(route('superuser.expense-categories.index'));
        $this->assertDatabaseHas('expense_categories', [
            'name' => 'International Flight Ticket',
            'code' => 'flight_ticket',
            'applicable_to' => ExpenseCategory::APPLICABLE_CANDIDATE,
        ]);

        // Update
        $response = $this->actingAs($this->superuser)->put("/superuser/expense-categories/{$exp->id}", [
            'name' => 'GAMCA / Biometrics Fee',
            'code' => 'gamca_med',
            'applicable_to' => ExpenseCategory::APPLICABLE_BOTH,
            'status' => 'active',
        ]);

        $response->assertRedirect(route('superuser.expense-categories.index'));
        $this->assertDatabaseHas('expense_categories', [
            'id' => $exp->id,
            'name' => 'GAMCA / Biometrics Fee',
            'applicable_to' => ExpenseCategory::APPLICABLE_BOTH,
        ]);

        // Toggle status
        $this->actingAs($this->superuser)->post("/superuser/expense-categories/{$exp->id}/toggle-status");
        $this->assertEquals('inactive', $exp->fresh()->status);
    }
}
