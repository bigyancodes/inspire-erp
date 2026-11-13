<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\MasterData\StoreJobCategoryRequest;
use App\Models\JobCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreJobCategoryRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validates_skill_level_and_unique_code(): void
    {
        JobCategory::factory()->create(['code' => 'ELEC-01']);
        $request = new StoreJobCategoryRequest;

        $invalid = Validator::make([
            'name' => 'Electrician',
            'code' => 'ELEC-01',
            'skill_level' => 'expert',
            'status' => 'active',
        ], $request->rules());

        $this->assertTrue($invalid->fails());
        $this->assertArrayHasKey('code', $invalid->errors()->toArray());
        $this->assertArrayHasKey('skill_level', $invalid->errors()->toArray());

        $valid = Validator::make([
            'name' => 'Plumber',
            'code' => 'PLMB-01',
            'skill_level' => JobCategory::SKILL_SKILLED,
            'status' => 'active',
        ], $request->rules());

        $this->assertFalse($valid->fails());
    }
}
