<?php

namespace Tests\Unit\Services;

use App\Services\PassportValidationService;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class PassportValidationServiceTest extends TestCase
{
    public function test_normalizes_and_validates_passport_numbers(): void
    {
        $service = new PassportValidationService;

        $this->assertSame('PA1234567', $service->normalize(' pa-1234 567 '));
        $this->assertTrue($service->isValidFormat('PA1234567'));
        $this->assertFalse($service->isValidFormat('123'));
        $this->assertFalse($service->isValidFormat('PA@12345'));
    }

    public function test_evaluates_expired_expiring_soon_and_valid_passports(): void
    {
        $service = new PassportValidationService;
        $ref = Carbon::parse('2026-06-01');

        $expired = $service->evaluateValidity(Carbon::parse('2026-05-01'), $ref);
        $this->assertSame('expired', $expired['status']);
        $this->assertFalse($expired['is_travel_ready']);

        $soon = $service->evaluateValidity(Carbon::parse('2026-09-01'), $ref);
        $this->assertSame('expiring_soon', $soon['status']);
        $this->assertFalse($soon['is_travel_ready']);

        $valid = $service->evaluateValidity(Carbon::parse('2028-06-01'), $ref);
        $this->assertSame('valid', $valid['status']);
        $this->assertTrue($valid['is_travel_ready']);
    }
}
