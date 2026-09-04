<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Country;
use App\Models\Demand;
use App\Models\DemandJob;
use App\Models\JobCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyDemandTest extends TestCase
{
    use RefreshDatabase;

    protected User $superuser;

    protected User $proUser;

    protected User $receptionist;

    protected Country $country;

    protected JobCategory $jobCategory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superuser = User::factory()->create([
            'role' => User::ROLE_SUPERUSER,
            'status' => 'active',
        ]);

        $this->proUser = User::factory()->create([
            'role' => User::ROLE_PRO,
            'status' => 'active',
        ]);

        $this->receptionist = User::factory()->create([
            'role' => User::ROLE_RECEPTION,
            'status' => 'active',
        ]);

        $this->country = Country::factory()->create([
            'name' => 'United Arab Emirates',
            'iso_code' => 'AE',
            'currency_code' => 'AED',
            'status' => 'active',
        ]);

        $this->jobCategory = JobCategory::factory()->create([
            'name' => 'Construction & Civil',
            'status' => 'active',
        ]);
    }

    public function test_authorized_users_can_view_companies_index(): void
    {
        $company = Company::factory()->create([
            'country_id' => $this->country->id,
            'name' => 'Al Habtoor Contracting',
            'code' => 'CMP-1001',
        ]);

        $response = $this->actingAs($this->receptionist)->get(route('companies.index'));
        $response->assertStatus(200);
        $response->assertSee('Al Habtoor Contracting');
        $response->assertSee('CMP-1001');
    }

    public function test_receptionist_cannot_create_company(): void
    {
        $response = $this->actingAs($this->receptionist)->get(route('companies.create'));
        $response->assertStatus(403);

        $response = $this->actingAs($this->receptionist)->post(route('companies.store'), [
            'name' => 'Unauthorized Company',
            'country_id' => $this->country->id,
        ]);
        $response->assertStatus(403);
    }

    public function test_pro_or_superuser_can_create_company_with_auto_code(): void
    {
        $data = [
            'name' => 'Emirates Engineering LLC',
            'country_id' => $this->country->id,
            'city' => 'Dubai',
            'registration_number' => 'CR-554433',
            'contact_person' => 'Rashid Al Nuaimi',
            'contact_email' => 'rashid@emirateseng.ae',
            'contact_phone' => '+971 4 888 1234',
            'status' => 'active',
        ];

        $response = $this->actingAs($this->proUser)->post(route('companies.store'), $data);
        $created = Company::where('name', 'Emirates Engineering LLC')->firstOrFail();
        $response->assertRedirect(route('companies.show', $created));

        $this->assertDatabaseHas('companies', [
            'name' => 'Emirates Engineering LLC',
            'city' => 'Dubai',
            'registration_number' => 'CR-554433',
            'contact_email' => 'rashid@emirateseng.ae',
        ]);

        $created = Company::where('name', 'Emirates Engineering LLC')->first();
        $this->assertNotNull($created->code);
        $this->assertStringStartsWith('CMP-', $created->code);
    }

    public function test_pro_can_update_company(): void
    {
        $company = Company::factory()->create([
            'country_id' => $this->country->id,
            'name' => 'Original Name LLC',
            'code' => 'CMP-9999',
        ]);

        $updateData = [
            'name' => 'Updated Name LLC',
            'code' => 'CMP-9999',
            'country_id' => $this->country->id,
            'city' => 'Abu Dhabi',
            'status' => 'active',
        ];

        $response = $this->actingAs($this->proUser)->put(route('companies.update', $company), $updateData);
        $response->assertRedirect(route('companies.show', $company));

        $this->assertDatabaseHas('companies', [
            'id' => $company->id,
            'name' => 'Updated Name LLC',
            'city' => 'Abu Dhabi',
        ]);
    }

    public function test_can_toggle_company_status(): void
    {
        $company = Company::factory()->create([
            'country_id' => $this->country->id,
            'status' => 'active',
        ]);

        $this->actingAs($this->proUser)->post(route('companies.toggle-status', $company));
        $this->assertEquals('inactive', $company->fresh()->status);

        $this->actingAs($this->proUser)->post(route('companies.toggle-status', $company));
        $this->assertEquals('active', $company->fresh()->status);
    }

    public function test_can_create_demand_with_multi_trade_jobs(): void
    {
        $company = Company::factory()->create(['country_id' => $this->country->id]);

        $demandData = [
            'company_id' => $company->id,
            'lot_number' => '998877',
            'title' => 'Burj Tower Expansion Project',
            'country_id' => $this->country->id,
            'currency' => 'AED',
            'status' => 'active',
            'approval_date' => now()->toDateString(),
            'expiry_date' => now()->addMonths(6)->toDateString(),
            'jobs' => [
                [
                    'job_category_id' => $this->jobCategory->id,
                    'job_title' => 'Master Carpenter',
                    'gender' => 'male',
                    'quota' => 20,
                    'basic_salary' => 1500.00,
                    'contract_years' => 2,
                    'food_provided' => 1,
                    'accommodation_provided' => 1,
                    'transport_provided' => 1,
                ],
                [
                    'job_category_id' => $this->jobCategory->id,
                    'job_title' => 'Structural Welder (3G/4G)',
                    'gender' => 'male',
                    'quota' => 15,
                    'basic_salary' => 1800.00,
                    'contract_years' => 2,
                    'food_provided' => 1,
                    'accommodation_provided' => 1,
                    'transport_provided' => 1,
                ],
            ],
        ];

        $response = $this->actingAs($this->proUser)->post(route('demands.store'), $demandData);
        $response->assertSessionHasNoErrors();
        $createdDemand = Demand::where('lot_number', '998877')->firstOrFail();
        $response->assertRedirect(route('demands.show', $createdDemand));

        $this->assertDatabaseHas('demands', [
            'lot_number' => '998877',
            'company_id' => $company->id,
            'total_quota' => 35, // 20 + 15 auto calculated
        ]);

        $this->assertDatabaseHas('demand_jobs', [
            'job_title' => 'Master Carpenter',
            'quota' => 20,
            'basic_salary' => 1500.00,
        ]);

        $this->assertDatabaseHas('demand_jobs', [
            'job_title' => 'Structural Welder (3G/4G)',
            'quota' => 15,
            'basic_salary' => 1800.00,
        ]);
    }

    public function test_can_update_demand_and_sync_jobs(): void
    {
        $company = Company::factory()->create(['country_id' => $this->country->id]);
        $demand = Demand::factory()->create([
            'company_id' => $company->id,
            'lot_number' => '112233',
            'total_quota' => 10,
        ]);

        DemandJob::factory()->create([
            'demand_id' => $demand->id,
            'job_category_id' => $this->jobCategory->id,
            'job_title' => 'Old Job',
            'quota' => 10,
        ]);

        $updateData = [
            'company_id' => $company->id,
            'lot_number' => '112233',
            'demand_code' => $demand->demand_code,
            'title' => 'Updated Project Title',
            'country_id' => $this->country->id,
            'currency' => 'AED',
            'status' => 'active',
            'jobs' => [
                [
                    'job_category_id' => $this->jobCategory->id,
                    'job_title' => 'Updated Electrician',
                    'gender' => 'male',
                    'quota' => 25,
                    'basic_salary' => 1400.00,
                    'contract_years' => 2,
                    'food_provided' => 1,
                    'accommodation_provided' => 1,
                    'transport_provided' => 1,
                ],
            ],
        ];

        $response = $this->actingAs($this->proUser)->put(route('demands.update', $demand), $updateData);
        $response->assertRedirect(route('demands.show', $demand));

        $this->assertDatabaseHas('demands', [
            'id' => $demand->id,
            'title' => 'Updated Project Title',
            'total_quota' => 25,
        ]);

        $this->assertDatabaseHas('demand_jobs', [
            'demand_id' => $demand->id,
            'job_title' => 'Updated Electrician',
            'quota' => 25,
        ]);

        $this->assertSoftDeleted('demand_jobs', [
            'job_title' => 'Old Job',
        ]);
    }

    public function test_lot_search_page_displays_active_lots(): void
    {
        $company = Company::factory()->create(['country_id' => $this->country->id, 'name' => 'Gulf Builders']);
        $demand = Demand::factory()->create([
            'company_id' => $company->id,
            'country_id' => $this->country->id,
            'lot_number' => 'LOT-777888',
            'title' => 'Infrastructure Project',
            'status' => 'active',
        ]);

        DemandJob::factory()->create([
            'demand_id' => $demand->id,
            'job_category_id' => $this->jobCategory->id,
            'job_title' => 'Civil Mason',
            'quota' => 50,
        ]);

        $response = $this->actingAs($this->receptionist)->get(route('lots.search', ['q' => '777888']));
        $response->assertStatus(200);
        $response->assertSee('LOT-777888');
        $response->assertSee('Infrastructure Project');
        $response->assertSee('Civil Mason');
    }

    public function test_lot_search_json_api_returns_structured_payload(): void
    {
        $company = Company::factory()->create(['country_id' => $this->country->id]);
        $demand = Demand::factory()->create([
            'company_id' => $company->id,
            'country_id' => $this->country->id,
            'lot_number' => 'LOT-999000',
            'status' => 'active',
        ]);

        DemandJob::factory()->create([
            'demand_id' => $demand->id,
            'job_category_id' => $this->jobCategory->id,
            'job_title' => 'Heavy Driver',
            'quota' => 12,
            'basic_salary' => 2200.00,
        ]);

        $response = $this->actingAs($this->receptionist)->get(route('lots.search', [
            'q' => '999000',
            'format' => 'json',
        ]));

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'lot_number' => 'LOT-999000',
            'job_title' => 'Heavy Driver',
            'quota' => 12,
        ]);
    }
}
