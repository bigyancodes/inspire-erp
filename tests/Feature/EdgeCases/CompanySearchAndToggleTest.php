<?php

namespace Tests\Feature\EdgeCases;

use App\Models\Company;
use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanySearchAndToggleTest extends TestCase
{
    use RefreshDatabase;

    public function test_filters_companies_and_toggles_active_status(): void
    {
        $head = User::factory()->head()->create();
        $qatar = Country::factory()->create(['name' => 'Qatar']);
        $company = Company::factory()->forCountry($qatar)->create([
            'name' => 'Doha Logistics Co',
            'status' => Company::STATUS_ACTIVE,
        ]);

        $this->actingAs($head)
            ->get(route('companies.index', ['country_id' => $qatar->id, 'q' => 'Doha']))
            ->assertOk()
            ->assertSee('Doha Logistics Co');

        $this->actingAs($head)
            ->post(route('companies.toggle-status', $company))
            ->assertRedirect();

        $this->assertSame(Company::STATUS_INACTIVE, $company->fresh()->status);
    }
}
