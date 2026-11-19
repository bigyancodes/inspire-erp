<?php

namespace Tests\Unit\Services;

use App\Services\ReferenceNumberGenerator;
use PHPUnit\Framework\TestCase;

class ReferenceNumberGeneratorTest extends TestCase
{
    public function test_formats_and_validates_erp_reference_codes(): void
    {
        $generator = new ReferenceNumberGenerator;

        $this->assertSame('INS-2026-0042', $generator->formatYearly('ins', 42, 2026));
        $this->assertSame('CMP-0007', $generator->formatSequential('cmp', 7));
        $this->assertTrue($generator->matchesYearlyFormat('RCP-2026-0001', 'rcp'));
        $this->assertFalse($generator->matchesYearlyFormat('EXP-2026-0001', 'rcp'));
    }
}
