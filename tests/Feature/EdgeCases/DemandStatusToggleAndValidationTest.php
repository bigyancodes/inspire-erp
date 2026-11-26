<?php

namespace Tests\Feature\EdgeCases;

use App\Models\Company;
use App\Models\Country;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemandStatusToggleAndValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthorized_roles_cannot_create_demands_and_missing_jobs_fails_validation(): void
    {
        $reception = User::factory()->reception()->create();
        $this->actingAs($reception)->post(route('demands.store'), [])->assertForbidden();

        $head = User::factory()->head()->create();
        $country = Country::factory()->create();
        $company = Company::factory()->forCountry($country)->create();

        $this->actingAs($head)
            ->post(route('demands.store'), [
                'company_id' => $company->id,
                'country_id' => $country->id,
                'lot_number' => 'LT-100200',
                'title' => 'Empty Trade Lot',
                'currency' => 'AED',
                'status' => 'active',
                'jobs' => [],
            ])
            ->assertSessionHasErrors('jobs');
    }
}
