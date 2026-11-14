<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\MasterData\StoreExpenseCategoryRequest;
use App\Models\ExpenseCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreExpenseCategoryRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_validates_applicable_to_option(): void
    {
        $request = new StoreExpenseCategoryRequest;

        $invalid = Validator::make([
            'name' => 'Office Rent',
            'code' => 'office_rent',
            'applicable_to' => 'unknown',
            'status' => 'active',
        ], $request->rules());

        $this->assertTrue($invalid->fails());
        $this->assertArrayHasKey('applicable_to', $invalid->errors()->toArray());

        $valid = Validator::make([
            'name' => 'Office Rent',
            'code' => 'office_rent',
            'applicable_to' => ExpenseCategory::APPLICABLE_AGENCY,
            'status' => 'active',
        ], $request->rules());

        $this->assertFalse($valid->fails());
    }
}
