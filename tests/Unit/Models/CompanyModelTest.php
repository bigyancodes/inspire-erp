<?php

namespace Tests\Unit\Models;

use App\Models\Company;
use App\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_auto_generates_company_code_and_formats_location(): void
    {
        $country = Country::factory()->create(['name' => 'Qatar']);
        $company = Company::factory()->create([
            'code' => null,
            'country_id' => $country->id,
            'city' => 'Doha',
            'status' => Company::STATUS_ACTIVE,
        ]);
        $company->load('country');

        $this->assertStringStartsWith('CMP-', $company->code);
        $this->assertTrue($company->isActive());
        $this->assertSame('Doha, Qatar', $company->displayLocation());
    }

    public function test_active_inactive_and_country_scopes(): void
    {
        $qatar = Country::factory()->create(['name' => 'Qatar']);
        $uae = Country::factory()->create(['name' => 'UAE']);

        Company::factory()->create(['country_id' => $qatar->id, 'status' => Company::STATUS_ACTIVE]);
        Company::factory()->create(['country_id' => $uae->id, 'status' => Company::STATUS_INACTIVE]);

        $this->assertSame(1, Company::active()->count());
        $this->assertSame(1, Company::inactive()->count());
        $this->assertSame(1, Company::forCountry($qatar->id)->count());
    }
}
