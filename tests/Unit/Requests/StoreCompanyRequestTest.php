<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\StoreCompanyRequest;
use App\Models\Country;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreCompanyRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validates_company_country_and_website_url(): void
    {
        $country = Country::factory()->create();
        $request = new StoreCompanyRequest;

        $invalid = Validator::make([
            'name' => 'Al Futtaim',
            'country_id' => 99999,
            'website' => 'not-a-url',
            'status' => 'active',
        ], $request->rules());

        $this->assertTrue($invalid->fails());
        $this->assertArrayHasKey('country_id', $invalid->errors()->toArray());
        $this->assertArrayHasKey('website', $invalid->errors()->toArray());

        $valid = Validator::make([
            'name' => 'Al Futtaim',
            'country_id' => $country->id,
            'website' => 'https://alfuttaim.example.com',
            'status' => 'active',
        ], $request->rules());

        $this->assertFalse($valid->fails());
    }
}
