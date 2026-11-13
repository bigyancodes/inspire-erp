<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\MasterData\StoreCountryRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreCountryRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_accepts_valid_country_payload(): void
    {
        $request = new StoreCountryRequest;

        $validator = Validator::make([
            'name' => 'Bahrain',
            'iso_code' => 'BH',
            'dial_code' => '+973',
            'currency_code' => 'BHD',
            'currency_symbol' => 'BD',
            'status' => 'active',
        ], $request->rules());

        $this->assertFalse($validator->fails());
    }

    public function test_rejects_invalid_iso_code_and_status(): void
    {
        $request = new StoreCountryRequest;

        $validator = Validator::make([
            'name' => '',
            'iso_code' => 'X',
            'currency_code' => '',
            'status' => 'archived',
        ], $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
        $this->assertArrayHasKey('iso_code', $validator->errors()->toArray());
        $this->assertArrayHasKey('currency_code', $validator->errors()->toArray());
        $this->assertArrayHasKey('status', $validator->errors()->toArray());
    }
}
