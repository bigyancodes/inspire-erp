<?php

namespace Tests\Unit\Services;

use App\Services\CurrencyFormatter;
use PHPUnit\Framework\TestCase;

class CurrencyFormatterTest extends TestCase
{
    public function test_formats_standard_negative_and_compact_currency_values(): void
    {
        $formatter = new CurrencyFormatter;

        $this->assertSame('NPR 12,500.00', $formatter->format(12500));
        $this->assertSame('-AED 450.50', $formatter->format(-450.5, 'aed'));
        $this->assertSame('NPR 1.5M', $formatter->compact(1_500_000));
        $this->assertSame('USD 42.5K', $formatter->compact(42_500, 'USD'));
        $this->assertSame('NPR 850', $formatter->compact(850));
    }
}
