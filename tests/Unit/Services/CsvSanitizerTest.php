<?php

namespace Tests\Unit\Services;

use App\Services\CsvSanitizer;
use PHPUnit\Framework\TestCase;

class CsvSanitizerTest extends TestCase
{
    public function test_neutralizes_spreadsheet_formula_injection_cells(): void
    {
        $sanitizer = new CsvSanitizer;

        $this->assertSame("'=CMD|' /C calc'!A0", $sanitizer->sanitizeCell("=CMD|' /C calc'!A0"));
        $this->assertSame("'+1+1", $sanitizer->sanitizeCell('+1+1'));
        $this->assertSame("'-2+3", $sanitizer->sanitizeCell('-2+3'));
        $this->assertSame("'@SUM(A1:A2)", $sanitizer->sanitizeCell('@SUM(A1:A2)'));
        $this->assertSame('Ram Bahadur', $sanitizer->sanitizeCell('Ram Bahadur'));
        $this->assertSame('', $sanitizer->sanitizeCell(null));

        $this->assertSame(
            ['INS-2026-0001', "'=HYPERLINK(\"http://evil\")", '15000'],
            $sanitizer->sanitizeRow(['INS-2026-0001', '=HYPERLINK("http://evil")', 15000])
        );
    }
}
