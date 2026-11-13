<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\MasterData\StoreDocumentTypeRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreDocumentTypeRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_enforces_file_size_bounds_and_required_fields(): void
    {
        $request = new StoreDocumentTypeRequest;

        $invalid = Validator::make([
            'name' => 'Police Report',
            'code' => 'police_report',
            'max_file_size_mb' => 100,
            'allowed_extensions' => '',
            'status' => 'active',
        ], $request->rules());

        $this->assertTrue($invalid->fails());
        $this->assertArrayHasKey('max_file_size_mb', $invalid->errors()->toArray());
        $this->assertArrayHasKey('allowed_extensions', $invalid->errors()->toArray());

        $valid = Validator::make([
            'name' => 'Police Report',
            'code' => 'police_report',
            'max_file_size_mb' => 10,
            'allowed_extensions' => 'pdf,jpg',
            'status' => 'active',
        ], $request->rules());

        $this->assertFalse($valid->fails());
    }
}
