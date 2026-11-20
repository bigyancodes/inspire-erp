<?php

namespace App\Services;

class CsvSanitizer
{
    /**
     * Characters that trigger formula evaluation in Excel / Google Sheets.
     *
     * @var list<string>
     */
    private const FORMULA_PREFIXES = ['=', '+', '-', '@', "\t", "\r"];

    /**
     * Neutralize a single CSV cell value against spreadsheet formula injection.
     */
    public function sanitizeCell(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $stringValue = (string) $value;

        if ($stringValue === '') {
            return '';
        }

        if (in_array($stringValue[0], self::FORMULA_PREFIXES, true)) {
            return "'".$stringValue;
        }

        return $stringValue;
    }

    /**
     * Sanitize an entire row of export values.
     *
     * @param  array<int|string, mixed>  $row
     * @return list<string>
     */
    public function sanitizeRow(array $row): array
    {
        return array_values(array_map(
            fn (mixed $cell): string => $this->sanitizeCell($cell),
            $row
        ));
    }
}
