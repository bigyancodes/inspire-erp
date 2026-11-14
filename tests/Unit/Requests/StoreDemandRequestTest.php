<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\StoreDemandRequest;
use App\Models\Company;
use App\Models\Country;
use App\Models\JobCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreDemandRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_requires_at_least_one_job_row_with_positive_quota(): void
    {
        $country = Country::factory()->create();
        $company = Company::factory()->create(['country_id' => $country->id]);
        $category = JobCategory::factory()->create();
        $request = new StoreDemandRequest;

        $invalid = Validator::make([
            'company_id' => $company->id,
            'country_id' => $country->id,
            'lot_number' => 'LOT-2026-01',
            'title' => 'Construction Crew',
            'currency' => 'AED',
            'status' => 'active',
            'jobs' => [],
        ], $request->rules());

        $this->assertTrue($invalid->fails());
        $this->assertArrayHasKey('jobs', $invalid->errors()->toArray());

        $valid = Validator::make([
            'company_id' => $company->id,
            'country_id' => $country->id,
            'lot_number' => 'LOT-2026-01',
            'title' => 'Construction Crew',
            'currency' => 'AED',
            'status' => 'active',
            'jobs' => [[
                'job_category_id' => $category->id,
                'job_title' => 'Mason',
                'quota' => 20,
                'basic_salary' => 1400,
            ]],
        ], $request->rules());

        $this->assertFalse($valid->fails());
    }
}
