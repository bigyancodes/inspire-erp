<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PassportOcrController extends Controller
{
    protected ?string $lastError = null;

    protected ?string $lastDossierError = null;

    /**
     * Process a passport image through Google Cloud Vision API
     * and extract structured MRZ data.
     */
    public function scan(Request $request): JsonResponse
    {
        $request->validate([
            'passport_image' => ['required', 'image', 'max:10240'],
        ]);

        $file = $request->file('passport_image');
        $imageContent = $this->optimizeImageForOcr($file->path());
        $mimeType = 'image/jpeg';

        $geminiKey = config('services.gemini.api_key');
        $googleVisionKey = config('services.google_vision.api_key');
        $openAiKey = config('services.openai.api_key');

        if (empty($geminiKey) && empty($googleVisionKey) && empty($openAiKey)) {
            return response()->json([
                'success' => false,
                'requires_setup' => true,
                'error' => 'No AI Vision key configured. Add GEMINI_API_KEY (Free at aistudio.google.com) or GOOGLE_VISION_API_KEY to your .env file. Alternatively, use the "Type / Paste MRZ" tab for 100% instant accuracy.',
            ], 422);
        }

        try {
            // 1. Try Google Gemini Multimodal Vision (High accuracy, understands passports & Nepali names)
            if (! empty($geminiKey)) {
                $geminiResult = $this->scanWithGemini($imageContent, $mimeType, $geminiKey);
                if ($geminiResult && count($geminiResult) >= 2) {
                    return response()->json([
                        'success' => true,
                        'engine' => 'Gemini AI Vision',
                        'fields' => $geminiResult,
                    ]);
                }
            }

            // 2. Try Google Cloud Vision API
            if (! empty($googleVisionKey)) {
                $visionResult = $this->scanWithGoogleVision($imageContent, $googleVisionKey);
                if ($visionResult['success']) {
                    return response()->json([
                        'success' => true,
                        'engine' => 'Google Cloud Vision',
                        'fields' => $visionResult['fields'],
                        'raw_text' => $visionResult['raw_text'] ?? null,
                    ]);
                }
            }

            // 3. Try OpenAI Vision
            if (! empty($openAiKey)) {
                $openAiResult = $this->scanWithOpenAi($imageContent, $mimeType, $openAiKey);
                if ($openAiResult && count($openAiResult) >= 2) {
                    return response()->json([
                        'success' => true,
                        'engine' => 'OpenAI Vision',
                        'fields' => $openAiResult,
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'error' => $this->lastError ?: 'Could not extract structured passport fields. Try a clearer photo or use the "Type / Paste MRZ" tab.',
            ], 422);
        } catch (\Exception $e) {
            Log::error('Passport OCR error', ['exception' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'error' => 'An unexpected error occurred during OCR: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Multimodal scanning via Google Gemini Flash.
     * Extremely high accuracy on ID documents & passports.
     *
     * @return array<string, string>|null
     */
    private function scanWithGemini(string $imageContent, string $mimeType, string $apiKey): ?array
    {
        $prompt = <<<'PROMPT'
You are an expert passport OCR reader specializing in international and Nepali passports.
Extract all information from this passport photo with 100% accuracy.
Read both the printed visual fields AND the two-line Machine Readable Zone (MRZ) at the bottom.

Return ONLY a valid JSON object with the following fields (leave empty string if not found):
{
    "first_name": "First given name only (e.g. Ram or Rabindra)",
    "middle_name": "Middle name if present (e.g. Bahadur or Prasad), otherwise empty string",
    "last_name": "Surname / Family name (e.g. Shrestha or Chai)",
    "passport_number": "Passport number (e.g. PA0123456 or 08123456)",
    "date_of_birth": "YYYY-MM-DD",
    "gender": "male or female",
    "passport_issue_date": "YYYY-MM-DD",
    "passport_expiry_date": "YYYY-MM-DD",
    "passport_issue_place": "Place of issue / District (e.g. Kathmandu, DAO)",
    "district": "Permanent district of candidate if visible"
}
Ensure dates are strictly in YYYY-MM-DD format.
PROMPT;

        $models = ['gemini-2.5-flash', 'gemini-3.5-flash-lite'];

        foreach ($models as $model) {
            try {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
                $payload = [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                                [
                                    'inline_data' => [
                                        'mime_type' => $mimeType,
                                        'data' => $imageContent,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'response_mime_type' => 'application/json',
                        'temperature' => 0.1,
                    ],
                ];

                if (app()->runningUnitTests()) {
                    $response = Http::timeout(25)->post($url, $payload);
                    $statusCode = $response->status();
                    $responseBody = $response->body();
                } else {
                    $ch = curl_init($url);
                    curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                        CURLOPT_POSTFIELDS => json_encode($payload),
                        CURLOPT_TIMEOUT => 25,
                        CURLOPT_SSL_VERIFYPEER => true,
                    ]);
                    $responseBody = curl_exec($ch);
                    $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                }

                if ($statusCode === 200 && ! empty($responseBody)) {
                    $json = json_decode($responseBody, true);
                    $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
                    $data = json_decode($text, true);

                    if (is_array($data)) {
                        $cleaned = array_filter($data, fn ($val) => ! empty($val) && is_string($val) && trim($val) !== '');

                        if (count($cleaned) >= 2) {
                            if (isset($cleaned['first_name'])) {
                                $cleaned['first_name'] = $this->titleCase($cleaned['first_name']);
                            }
                            if (isset($cleaned['middle_name'])) {
                                $cleaned['middle_name'] = $this->titleCase($cleaned['middle_name']);
                            }
                            // Auto-split multi-word first name if middle name wasn't populated separately
                            if (isset($cleaned['first_name']) && empty($cleaned['middle_name'])) {
                                $nameTokens = explode(' ', $cleaned['first_name']);
                                if (count($nameTokens) > 1) {
                                    $cleaned['first_name'] = $nameTokens[0];
                                    $cleaned['middle_name'] = implode(' ', array_slice($nameTokens, 1));
                                }
                            }
                            if (isset($cleaned['last_name'])) {
                                $cleaned['last_name'] = $this->titleCase($cleaned['last_name']);
                            }
                            if (isset($cleaned['passport_issue_place'])) {
                                $cleaned['passport_issue_place'] = $this->titleCase($cleaned['passport_issue_place']);
                            }
                            if (isset($cleaned['district'])) {
                                $cleaned['district'] = $this->titleCase($cleaned['district']);
                            }
                            if (isset($cleaned['gender'])) {
                                $cleaned['gender'] = strtolower($cleaned['gender']);
                            }
                            if (isset($cleaned['passport_number'])) {
                                $cleaned['passport_number'] = strtoupper(trim($cleaned['passport_number']));
                            }

                            return $cleaned;
                        }
                    }
                } else {
                    $json = ! empty($responseBody) ? json_decode($responseBody, true) : null;
                    $errorMsg = $json['error']['message'] ?? null;
                    if ($errorMsg) {
                        $this->lastError = $errorMsg;
                    }
                }
            } catch (\Exception $e) {
                Log::warning("Gemini model {$model} OCR failed", ['error' => $e->getMessage()]);
            }
        }

        return null;
    }

    /**
     * Process passport through Google Cloud Vision API.
     *
     * @return array{success: bool, fields?: array<string, string>, raw_text?: string, error?: string}
     */
    private function scanWithGoogleVision(string $imageContent, string $apiKey): array
    {
        $response = Http::timeout(30)->post(
            "https://vision.googleapis.com/v1/images:annotate?key={$apiKey}",
            [
                'requests' => [
                    [
                        'image' => [
                            'content' => $imageContent,
                        ],
                        'features' => [
                            ['type' => 'TEXT_DETECTION'],
                        ],
                        'imageContext' => [
                            'languageHints' => ['en'],
                        ],
                    ],
                ],
            ]
        );

        if ($response->failed()) {
            $errorMsg = $response->json('error.message') ?? 'Google Vision request failed';
            $this->lastError = $errorMsg;

            return ['success' => false, 'error' => $errorMsg];
        }

        $data = $response->json();
        $fullText = $data['responses'][0]['textAnnotations'][0]['description'] ?? '';

        if (empty($fullText)) {
            return ['success' => false, 'error' => 'No text detected'];
        }

        $parsed = $this->parseMrzFromText($fullText);

        if (! $parsed || count($parsed) < 2) {
            $parsed = $this->parseVisualFields($fullText);
        }

        if ($parsed && count($parsed) >= 2) {
            return [
                'success' => true,
                'fields' => $parsed,
                'raw_text' => $fullText,
            ];
        }

        return ['success' => false, 'raw_text' => $fullText];
    }

    /**
     * Scanning via OpenAI GPT-4o-mini Vision.
     *
     * @return array<string, string>|null
     */
    private function scanWithOpenAi(string $imageContent, string $mimeType, string $apiKey): ?array
    {
        $prompt = 'Extract all passport data from this image into JSON with keys: first_name, middle_name, last_name, passport_number, date_of_birth (YYYY-MM-DD), gender (male/female), passport_issue_date (YYYY-MM-DD), passport_expiry_date (YYYY-MM-DD), passport_issue_place, district. Only return valid JSON.';

        try {
            $response = Http::timeout(30)->withToken($apiKey)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o-mini',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => [
                            ['type' => 'text', 'text' => $prompt],
                            [
                                'type' => 'image_url',
                                'image_url' => [
                                    'url' => "data:{$mimeType};base64,{$imageContent}",
                                ],
                            ],
                        ],
                    ],
                ],
                'response_format' => ['type' => 'json_object'],
                'temperature' => 0.1,
            ]);

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');
                $data = json_decode($content, true);

                if (is_array($data)) {
                    $cleaned = array_filter($data, fn ($val) => ! empty($val) && is_string($val) && trim($val) !== '');
                    if (count($cleaned) >= 2) {
                        return $cleaned;
                    }
                }
            }
        } catch (\Exception $e) {
            Log::warning('OpenAI Vision OCR failed', ['error' => $e->getMessage()]);
        }

        return null;
    }

    /**
     * Extract MRZ lines from OCR text and parse them according to ICAO 9303 TD3 standard.
     *
     * @return array<string, string>|null
     */
    private function parseMrzFromText(string $text): ?array
    {
        $lines = preg_split('/\r?\n/', $text);
        $candidates = [];

        foreach ($lines as $line) {
            $cleaned = $this->cleanMrzLine($line);

            if (strlen($cleaned) >= 30 && strlen($cleaned) <= 50) {
                $ltCount = substr_count($cleaned, '<');

                if ($ltCount >= 1 || str_starts_with($cleaned, 'P')) {
                    // Normalize to 44 characters (TD3 passport standard)
                    if (strlen($cleaned) < 44) {
                        $cleaned .= str_repeat('<', 44 - strlen($cleaned));
                    } elseif (strlen($cleaned) > 44) {
                        $cleaned = substr($cleaned, 0, 44);
                    }

                    $candidates[] = $cleaned;
                }
            }
        }

        if (count($candidates) < 2) {
            return null;
        }

        // Find line1 (starts with P = name line) and line2 (data line with digits)
        $line1 = null;
        $line2 = null;

        foreach ($candidates as $c) {
            if (! $line1 && str_starts_with($c, 'P')) {
                $line1 = $c;
            } elseif (! $line2 && ! str_starts_with($c, 'P')) {
                $digitCount = preg_match_all('/\d/', $c);
                if ($digitCount >= 4) {
                    $line2 = $c;
                }
            }
        }

        // Fallback: use last two candidates
        if (! $line1 || ! $line2) {
            $line1 = $candidates[count($candidates) - 2];
            $line2 = $candidates[count($candidates) - 1];
        }

        // Ensure line1 starts with P
        if (str_starts_with($line2, 'P') && ! str_starts_with($line1, 'P')) {
            [$line1, $line2] = [$line2, $line1];
        }

        return $this->parseMrzLines($line1, $line2);
    }

    /**
     * Clean a raw OCR line into valid MRZ characters (A-Z, 0-9, <).
     */
    private function cleanMrzLine(string $line): string
    {
        $line = strtoupper(trim($line));
        $line = preg_replace('/\s+/', '', $line);

        // Common OCR substitutions for MRZ
        $replacements = [
            '«' => '<', '»' => '<', '‹' => '<', '›' => '<',
            '(' => '<', ')' => '<', '{' => '<', '}' => '<', '[' => '<', ']' => '<',
            '/' => '<', '\\' => '<', '|' => '<',
            '—' => '<', '–' => '<', '_' => '<', '-' => '<', '~' => '<',
            '.' => '<', ',' => '<', ';' => '<', ':' => '<',
        ];

        $line = strtr($line, $replacements);

        // Remove any remaining non-MRZ characters
        return preg_replace('/[^A-Z0-9<]/', '', $line);
    }

    /**
     * Parse two MRZ lines according to ICAO 9303 TD3 standard.
     *
     * Line 1: P<ISSUING_STATE<SURNAME<<GIVEN<NAMES<<<<...
     * Line 2: PASSPORT#__CHECK_NATIONALITY_DOB___CHECK_SEX_EXPIRY__CHECK_PERSONAL#_______CHECK_COMPOSITE
     *
     * @return array<string, string>|null
     */
    private function parseMrzLines(string $line1, string $line2): ?array
    {
        $result = [];

        // --- LINE 1: Name extraction ---
        if (strlen($line1) >= 10) {
            $namePortion = $line1;

            // Remove type indicator (P<) and issuing state code (3 chars)
            if (str_starts_with($namePortion, 'P<') && strlen($namePortion) > 5) {
                $namePortion = substr($namePortion, 5);
            } elseif (str_starts_with($namePortion, 'P') && strlen($namePortion) > 4) {
                $namePortion = substr($namePortion, 4);
            }

            // Split surname << given names
            $parts = preg_split('/<<+/', $namePortion, 2);

            if (! empty($parts[0])) {
                $surname = str_replace('<', ' ', trim($parts[0]));
                $surnameTokens = array_filter(explode(' ', $surname), fn ($t) => strlen($t) >= 2);

                if (! empty($surnameTokens)) {
                    $result['last_name'] = $this->titleCase(implode(' ', $surnameTokens));
                }
            }

            if (isset($parts[1])) {
                $givenRaw = str_replace('<', ' ', trim($parts[1]));
                $givenParts = array_filter(explode(' ', $givenRaw), fn ($t) => strlen($t) >= 2);

                if (! empty($givenParts)) {
                    $givenParts = array_values($givenParts);
                    $result['first_name'] = $this->titleCase($givenParts[0]);

                    if (count($givenParts) > 1) {
                        $result['middle_name'] = $this->titleCase(implode(' ', array_slice($givenParts, 1)));
                    }
                }
            }
        }

        // --- LINE 2: Passport number, DOB, sex, expiry ---
        if (strlen($line2) >= 25) {
            // Passport number: positions 0-8, check digit at 9
            $ppField = substr($line2, 0, 9);
            $ppCheck = $line2[9] ?? '';
            $rawPP = str_replace('<', '', $ppField);

            // Auto-correct using check digit
            $correctedPP = $this->autoCorrectField($ppField, $ppCheck);
            $correctedPPClean = str_replace('<', '', $correctedPP);

            if (preg_match('/^P[A-Z]/i', $correctedPPClean)) {
                $prefix = strtoupper(substr($correctedPPClean, 0, 2));
                $digits = preg_replace('/\D/', '', substr($correctedPPClean, 2));
                $correctedPPClean = $prefix.$digits;
            }

            if (strlen($correctedPPClean) >= 6) {
                $result['passport_number'] = $correctedPPClean;
            }

            // Date of birth: positions 13-18, check digit at 19
            if (strlen($line2) >= 20) {
                $dobField = substr($line2, 13, 6);
                $dobCheck = $line2[19] ?? '';
                $correctedDob = $this->autoCorrectField($dobField, $dobCheck);
                $dob = $this->sanitizeDigits($correctedDob);

                if (strlen($dob) === 6) {
                    $yy = (int) substr($dob, 0, 2);
                    $mm = substr($dob, 2, 2);
                    $dd = substr($dob, 4, 2);
                    $fullYear = $yy > 40 ? (1900 + $yy) : (2000 + $yy);
                    $mInt = (int) $mm;
                    $dInt = (int) $dd;

                    if ($mInt >= 1 && $mInt <= 12 && $dInt >= 1 && $dInt <= 31) {
                        $result['date_of_birth'] = "{$fullYear}-{$mm}-{$dd}";
                    }
                }
            }

            // Sex: position 20
            if (strlen($line2) >= 21) {
                $sexChar = strtoupper($line2[20]);

                if (in_array($sexChar, ['M', '1', 'L'])) {
                    $result['gender'] = 'male';
                } elseif (in_array($sexChar, ['F', 'E', 'P'])) {
                    $result['gender'] = 'female';
                }
            }

            // Expiry date: positions 21-26, check digit at 27
            if (strlen($line2) >= 28) {
                $expField = substr($line2, 21, 6);
                $expCheck = $line2[27] ?? '';
                $correctedExp = $this->autoCorrectField($expField, $expCheck);
                $exp = $this->sanitizeDigits($correctedExp);

                if (strlen($exp) === 6) {
                    $yy = (int) substr($exp, 0, 2);
                    $mm = substr($exp, 2, 2);
                    $dd = substr($exp, 4, 2);
                    $fullYear = 2000 + $yy;
                    $mInt = (int) $mm;
                    $dInt = (int) $dd;

                    if ($mInt >= 1 && $mInt <= 12 && $dInt >= 1 && $dInt <= 31) {
                        $result['passport_expiry_date'] = "{$fullYear}-{$mm}-{$dd}";
                        $issueYear = $fullYear - 10;
                        $issueDay = str_pad(min(31, $dInt + 1), 2, '0', STR_PAD_LEFT);
                        $result['passport_issue_date'] = "{$issueYear}-{$mm}-{$issueDay}";
                    }
                }
            }
        }

        return count($result) >= 2 ? $result : null;
    }

    /**
     * Fallback: parse visual text fields from the passport (non-MRZ zone).
     *
     * @return array<string, string>|null
     */
    private function parseVisualFields(string $text): ?array
    {
        $result = [];
        $upper = strtoupper($text);

        // Passport number patterns (Nepali: PA, PB, PC prefix + 7 digits)
        if (preg_match('/\b(P[ABC]\d{7}|[A-Z]\d{7,8}|\d{8})\b/', $upper, $m)) {
            $result['passport_number'] = $m[1];
        }

        // Surname / family name
        if (preg_match('/(?:SURNAME|FAMILY\s*NAME)[:\s]*([A-Z]+(?:\s+[A-Z]+)*)/i', $upper, $m)) {
            $result['last_name'] = $this->titleCase(trim($m[1]));
        }

        // Given names
        if (preg_match('/(?:GIVEN\s*NAMES?|FIRST\s*NAME)[:\s]*([A-Z]+(?:\s+[A-Z]+)*)/i', $upper, $m)) {
            $parts = preg_split('/\s+/', trim($m[1]));
            $result['first_name'] = $this->titleCase($parts[0]);

            if (count($parts) > 1) {
                $result['middle_name'] = $this->titleCase(implode(' ', array_slice($parts, 1)));
            }
        }

        // Gender
        if (preg_match('/\b(MALE|PURUSH)\b/i', $text)) {
            $result['gender'] = 'male';
        } elseif (preg_match('/\b(FEMALE|MAHILA)\b/i', $text)) {
            $result['gender'] = 'female';
        }

        // Date of birth
        if (preg_match('/(?:DATE\s*OF\s*BIRTH|DOB|BIRTH\s*DATE)[:\s]*(\d{2}[\s\/\-\.]\d{2}[\s\/\-\.]\d{4})/i', $text, $m)) {
            $dateParts = preg_split('/[\s\/\-\.]/', $m[1]);
            if (count($dateParts) === 3) {
                $result['date_of_birth'] = "{$dateParts[2]}-{$dateParts[1]}-{$dateParts[0]}";
            }
        }

        return count($result) >= 2 ? $result : null;
    }

    /**
     * Calculate MRZ check digit using ICAO 9303 algorithm (weights: 7, 3, 1).
     */
    private function calculateCheckDigit(string $str): int
    {
        $weights = [7, 3, 1];
        $sum = 0;

        for ($i = 0; $i < strlen($str); $i++) {
            $c = $str[$i];

            if ($c >= '0' && $c <= '9') {
                $val = (int) $c;
            } elseif ($c >= 'A' && $c <= 'Z') {
                $val = ord($c) - 55;
            } else {
                $val = 0; // '<' filler
            }

            $sum += $val * $weights[$i % 3];
        }

        return $sum % 10;
    }

    /**
     * Attempt to auto-correct an MRZ field using its check digit.
     * Tries single-character substitutions for common OCR confusions.
     */
    private function autoCorrectField(string $field, string $expectedCheck): string
    {
        if ((string) $this->calculateCheckDigit($field) === $expectedCheck) {
            return $field;
        }

        $confusions = [
            '0' => ['O', 'D', 'Q'], 'O' => ['0', 'D', 'Q'], 'D' => ['0', 'O'],
            '1' => ['I', 'L', '7'], 'I' => ['1', 'L'], 'L' => ['1', 'I'],
            '2' => ['Z'], 'Z' => ['2'],
            '5' => ['S'], 'S' => ['5'],
            '6' => ['G', 'B'], 'G' => ['6'],
            '8' => ['B', '6'], 'B' => ['8', '6'],
        ];

        for ($pos = 0; $pos < strlen($field); $pos++) {
            $original = $field[$pos];
            $alternatives = $confusions[$original] ?? [];

            foreach ($alternatives as $alt) {
                $candidate = substr($field, 0, $pos).$alt.substr($field, $pos + 1);

                if ((string) $this->calculateCheckDigit($candidate) === $expectedCheck) {
                    return $candidate;
                }
            }
        }

        return $field;
    }

    /**
     * Convert ambiguous letters to digits for numeric MRZ fields.
     */
    private function sanitizeDigits(string $str): string
    {
        $map = [
            'O' => '0', 'Q' => '0', 'D' => '0',
            'I' => '1', 'L' => '1',
            'Z' => '2',
            'S' => '5',
            'G' => '6',
            'B' => '8',
        ];

        $result = strtr(strtoupper($str), $map);

        return preg_replace('/\D/', '', $result);
    }

    /**
     * Convert a string to Title Case.
     */
    private function titleCase(string $str): string
    {
        return mb_convert_case(mb_strtolower($str), MB_CASE_TITLE);
    }

    /**
     * Optimize and downscale passport image before sending to AI API.
     * Prevents Windows Guzzle "fwrite(): Unable to create temporary file"
     * errors by keeping the base64 payload under 500KB while preserving
     * high resolution for text recognition.
     */
    private function optimizeImageForOcr(string $filePath): string
    {
        if (! extension_loaded('gd')) {
            return base64_encode(file_get_contents($filePath));
        }

        $imageInfo = @getimagesize($filePath);
        if (! $imageInfo) {
            return base64_encode(file_get_contents($filePath));
        }

        [$origWidth, $origHeight, $type] = $imageInfo;
        $maxDim = 1600;

        // If image is already reasonably small, keep as is
        if ($origWidth <= $maxDim && $origHeight <= $maxDim && filesize($filePath) < 500000) {
            return base64_encode(file_get_contents($filePath));
        }

        $src = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($filePath),
            IMAGETYPE_PNG => @imagecreatefrompng($filePath),
            IMAGETYPE_WEBP => @imagecreatefromwebp($filePath),
            default => null,
        };

        if (! $src) {
            return base64_encode(file_get_contents($filePath));
        }

        $ratio = min($maxDim / $origWidth, $maxDim / $origHeight, 1.0);
        $newWidth = (int) round($origWidth * $ratio);
        $newHeight = (int) round($origHeight * $ratio);

        $dst = imagecreatetruecolor($newWidth, $newHeight);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);

        ob_start();
        imagejpeg($dst, null, 88);
        $optimizedData = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        return base64_encode($optimizedData);
    }

    /**
     * Process multiple candidate documents / multi-page scans (PDFs & Images),
     * classify each document type with Gemini Multimodal AI,
     * extract candidate information and store temporary files for auto-filing.
     */
    public function scanDossier(Request $request): JsonResponse
    {
        @set_time_limit(180);
        @ini_set('max_execution_time', '180');
        $this->lastDossierError = null;

        $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:15'],
            'files.*' => ['required', 'file', 'max:15360', 'mimes:pdf,jpg,jpeg,png,webp'],
            'master_files' => ['sometimes', 'array', 'max:15'],
            'master_files.*' => ['required', 'file', 'max:15360', 'mimes:pdf'],
            'page_sources' => ['sometimes', 'array', 'max:15'],
            'page_sources.*.master_index' => ['required', 'integer', 'min:0'],
            'page_sources.*.page_number' => ['required', 'integer', 'min:1', 'max:15'],
        ]);

        $uploadedFiles = $request->file('files');
        $sessionToken = (string) Str::uuid();
        $tempDir = "temp_dossiers/{$sessionToken}";
        Storage::disk('local')->makeDirectory($tempDir);

        $docTypes = DocumentType::where('status', 'active')->get();
        $geminiKey = config('services.gemini.api_key');

        $mergedCandidateFields = [];
        $classifiedDocuments = [];
        $filesMetadata = [];

        // 1. Store temporary files and prepare base64 payloads
        foreach ($uploadedFiles as $index => $file) {
            $origName = $file->getClientOriginalName();
            $ext = strtolower($file->getClientOriginalExtension());
            $tempFileName = "tmp_{$sessionToken}_{$index}.".$ext;

            $storedPath = Storage::disk('local')->putFileAs($tempDir, $file, $tempFileName);
            $fullPath = Storage::disk('local')->path($storedPath);
            $fileSize = $file->getSize();

            $isPdf = ($ext === 'pdf');
            $mimeType = $isPdf ? 'application/pdf' : ($file->getMimeType() ?: 'image/jpeg');

            $fileBase64 = $isPdf
                ? base64_encode(file_get_contents($fullPath))
                : $this->optimizeImageForOcr($fullPath);

            $filesMetadata[$index] = [
                'orig_name' => $origName,
                'ext' => $ext,
                'temp_file_name' => $tempFileName,
                'file_size' => $fileSize,
                'is_pdf' => $isPdf,
                'mime_type' => $mimeType,
                'file_base64' => $fileBase64,
            ];
        }

        // 2. Classify each complete PDF once, then assign its page results to the split files.
        $classifications = [];
        if (! empty($geminiKey)) {
            $pageSources = $request->input('page_sources', []);
            foreach ($request->file('master_files', []) as $masterIndex => $masterFile) {
                $masterName = $masterFile->getClientOriginalName();
                $masterBase = pathinfo($masterName, PATHINFO_FILENAME);
                $pageIndexes = [];

                foreach ($filesMetadata as $index => $meta) {
                    if (array_key_exists($index, $pageSources)) {
                        $source = $pageSources[$index];
                        if ((int) ($source['master_index'] ?? -1) === $masterIndex && $meta['is_pdf']) {
                            $pageIndexes[(int) $source['page_number']] = $index;
                        }
                    } elseif (empty($pageSources) && preg_match('/^'.preg_quote($masterBase, '/').' \(Page ([1-9][0-9]*)\)\.pdf$/i', $meta['orig_name'], $matches)) {
                        $pageIndexes[(int) $matches[1]] = $index;
                    }
                }

                if (empty($pageIndexes)) {
                    continue;
                }

                $masterClassification = $this->classifyDocumentWithGemini(
                    base64_encode(file_get_contents($masterFile->getRealPath())),
                    'application/pdf',
                    $geminiKey,
                    $masterName
                );

                if (! $masterClassification) {
                    foreach ($pageIndexes as $index) {
                        $classifications[$index] = [
                            'document_type' => 'other',
                            'summary' => 'AI classification unavailable; select the correct filing slot before saving.',
                            'needs_review' => true,
                        ];
                    }

                    continue;
                }

                foreach (is_array($masterClassification['pages'] ?? null) ? $masterClassification['pages'] : [] as $page) {
                    $pageNumber = (int) ($page['page_number'] ?? 0);
                    if (! isset($pageIndexes[$pageNumber]) || ! is_array($page)) {
                        continue;
                    }

                    $candidateDetails = is_array($masterClassification['candidate_details'] ?? null)
                        ? $masterClassification['candidate_details']
                        : [];
                    unset($candidateDetails['phone'], $candidateDetails['email']);

                    $classifications[$pageIndexes[$pageNumber]] = [
                        'document_type' => $page['document_type'] ?? 'other',
                        'summary' => $page['summary'] ?? null,
                        'expiry_date' => $page['expiry_date'] ?? null,
                        'status' => $page['status'] ?? null,
                        'candidate_details' => $candidateDetails,
                        'pages' => [$page],
                    ];
                }
            }

            $unclassifiedFiles = array_diff_key($filesMetadata, $classifications);
            $classifications += $this->classifyDocumentsParallelWithGemini($unclassifiedFiles, $geminiKey);
        } else {
            $this->lastDossierError = 'AI OCR is not configured. Select each Filing Slot and enter candidate details manually.';
        }

        // 3. Process each document's pages and candidate details
        foreach ($filesMetadata as $index => $meta) {
            $origName = $meta['orig_name'];
            $ext = $meta['ext'];
            $tempFileName = $meta['temp_file_name'];
            $fileSize = $meta['file_size'];
            $isPdf = $meta['is_pdf'];
            $mimeType = $meta['mime_type'];

            $classification = $classifications[$index] ?? null;

            $needsReview = ! $classification || ! empty($classification['needs_review']);
            if (! $classification) {
                $classification = $this->heuristicClassification($origName, $ext);
            }

            $pages = ! empty($classification['pages']) && is_array($classification['pages'])
                ? $classification['pages']
                : [];

            if ($isPdf && count($pages) > 1) {
                Storage::disk('local')->deleteDirectory($tempDir);

                return response()->json([
                    'success' => false,
                    'error' => "{$origName} has multiple pages. Please upload it through the Smart Dossier form so each page can be separated before classification.",
                ], 422);
            }

            $singlePage = count($pages) === 1 && is_array(reset($pages)) ? reset($pages) : [];
            $detectedCode = ! empty($singlePage['document_type'])
                ? $singlePage['document_type']
                : ($classification['document_type'] ?? 'other');
            $detectedCode = $this->normalizeDocumentTypeCode((string) $detectedCode);
            $matchedDocType = $docTypes->firstWhere('code', $detectedCode) ?? $docTypes->firstWhere('code', 'other');
            $needsReview = $needsReview || ($detectedCode !== $matchedDocType->code);

            $classifiedDocuments[] = [
                'id' => (string) Str::uuid(),
                'temp_id' => $tempFileName,
                'session_token' => $sessionToken,
                'original_name' => $origName,
                'mime_type' => $mimeType,
                'is_pdf' => $isPdf,
                'file_size' => $fileSize,
                'file_size_formatted' => $this->formatFileSize($fileSize),
                'document_type_id' => $matchedDocType->id,
                'document_type_code' => $matchedDocType->code,
                'document_type_name' => $matchedDocType->name,
                'summary' => ($singlePage['summary'] ?? null) ?: ($classification['summary'] ?? $origName),
                'expiry_date' => ($singlePage['expiry_date'] ?? null) ?: ($classification['expiry_date'] ?? null),
                'badge_icon' => $this->getIconForDocType($matchedDocType->code),
                'needs_review' => $needsReview,
            ];

            $detailSources = [
                $classification['candidate_details'] ?? [],
                $classification['extracted_data'] ?? [],
                $singlePage['extracted_data'] ?? [],
            ];
            $passportFields = [
                'first_name', 'middle_name', 'last_name', 'passport_number', 'date_of_birth',
                'gender', 'passport_issue_date', 'passport_expiry_date', 'passport_issue_place',
                'district', 'province', 'address',
            ];
            $contactSource = $detectedCode === 'passport'
                || ($detectedCode === 'other' && preg_match('/\b(cv|curriculum vitae|resume|résumé|bio.?data)\b/i', (string) ($singlePage['summary'] ?? $classification['summary'] ?? '')));

            foreach ($detailSources as $details) {
                if (! is_array($details)) {
                    continue;
                }

                foreach ($details as $field => $val) {
                    if (in_array($field, ['phone', 'email'], true) && ! $contactSource) {
                        continue;
                    }

                    if (! empty($val) && is_string($val) && trim($val) !== '') {
                        $val = trim($val);
                        if (in_array($field, ['first_name', 'middle_name', 'last_name', 'passport_issue_place', 'district', 'province'])) {
                            $val = $this->titleCase($val);
                        }
                        if ($field === 'passport_number') {
                            $val = strtoupper($val);
                        }
                        if (empty($mergedCandidateFields[$field]) || ($detectedCode === 'passport' && in_array($field, $passportFields, true))) {
                            $mergedCandidateFields[$field] = $val;
                        }
                    }
                }
            }

            // Check medical status from document classification
            $documentStatus = $singlePage['status'] ?? $classification['status'] ?? null;
            if (! empty($documentStatus)) {
                $statusLower = strtolower($documentStatus);
                if (str_contains($statusLower, 'fit') && ! str_contains($statusLower, 'unfit')) {
                    $mergedCandidateFields['medical_status'] = 'fit';
                } elseif (str_contains($statusLower, 'unfit')) {
                    $mergedCandidateFields['medical_status'] = 'unfit';
                }
            }

            if (! empty($mergedCandidateFields['trade_title']) && empty($mergedCandidateFields['experience_details'])) {
                $mergedCandidateFields['experience_details'] = 'Trade: '.$mergedCandidateFields['trade_title'];
            }
        }

        $masterDocType = $docTypes->firstWhere('code', 'complete_dossier');
        foreach ($request->file('master_files', []) as $index => $masterFile) {
            $originalName = $masterFile->getClientOriginalName();
            $tempId = "master_{$sessionToken}_{$index}.pdf";
            if (! Storage::disk('local')->putFileAs($tempDir, $masterFile, $tempId)) {
                Storage::disk('local')->deleteDirectory($tempDir);

                return response()->json(['success' => false, 'error' => 'Could not save the original PDF. Please try again.'], 500);
            }
            $fileSize = $masterFile->getSize();

            $classifiedDocuments[] = [
                'id' => (string) Str::uuid(),
                'temp_id' => $tempId,
                'session_token' => $sessionToken,
                'original_name' => pathinfo($originalName, PATHINFO_FILENAME).' (Complete Master Bundle).pdf',
                'mime_type' => 'application/pdf',
                'is_pdf' => true,
                'file_size' => $fileSize,
                'file_size_formatted' => $this->formatFileSize($fileSize),
                'document_type_id' => $masterDocType->id,
                'document_type_code' => 'complete_dossier',
                'document_type_name' => $masterDocType->name,
                'summary' => 'Original complete PDF containing all pages.',
                'expiry_date' => null,
                'badge_icon' => '📑',
            ];
        }

        // Clean up multi-word first names if middle name is empty
        if (! empty($mergedCandidateFields['first_name']) && empty($mergedCandidateFields['middle_name'])) {
            $parts = explode(' ', $mergedCandidateFields['first_name']);
            if (count($parts) >= 2) {
                $mergedCandidateFields['first_name'] = array_shift($parts);
                $mergedCandidateFields['middle_name'] = implode(' ', $parts);
            }
        }

        return response()->json([
            'success' => true,
            'session_token' => $sessionToken,
            'candidate_fields' => $mergedCandidateFields,
            'documents' => $classifiedDocuments,
            'analysis_warning' => collect($classifiedDocuments)->contains(fn (array $document) => ! empty($document['needs_review']))
                ? ($this->lastDossierError ?? 'Some pages could not be classified. Check their Filing Slots and candidate details before saving.')
                : null,
        ]);
    }

    private function normalizeDocumentTypeCode(string $code): string
    {
        $code = Str::snake(trim($code));

        return match ($code) {
            'passport_bio_page', 'passport_copy', 'original_passport' => 'passport',
            'passport_photo', 'passport_size_photo', 'portrait', 'photograph' => 'photo',
            'police_clearance', 'police_clearance_certificate', 'police_certificate', 'pcc' => 'police_report',
            'medical_fitness', 'medical_fitness_report', 'gamca', 'gamca_report' => 'medical_report',
            default => $code,
        };
    }

    /**
     * Parallel document classification via curl_multi for fast batch uploads.
     *
     * @param  array<int, array{file_base64: string, mime_type: string, orig_name: string}>  $filesList
     * @return array<int, array|null>
     */
    private function classifyDocumentsParallelWithGemini(array $filesList, string $apiKey): array
    {
        if (empty($filesList)) {
            return [];
        }

        if (count($filesList) === 1) {
            $key = array_key_first($filesList);
            $item = $filesList[$key];

            return [$key => $this->classifyDocumentWithGemini($item['file_base64'], $item['mime_type'], $apiKey, $item['orig_name'])];
        }

        if (app()->runningUnitTests()) {
            $res = [];
            foreach ($filesList as $k => $item) {
                $res[$k] = $this->classifyDocumentWithGemini($item['file_base64'], $item['mime_type'], $apiKey, $item['orig_name']);
            }

            return $res;
        }

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";
        $mh = curl_multi_init();
        $handles = [];

        foreach ($filesList as $k => $item) {
            $prompt = $this->buildClassificationPrompt($item['orig_name']);
            $payload = [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inline_data' => [
                                    'mime_type' => $item['mime_type'],
                                    'data' => $item['file_base64'],
                                ],
                            ],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'response_mime_type' => 'application/json',
                    'temperature' => 0.1,
                ],
            ];

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_TIMEOUT => 45,
                CURLOPT_SSL_VERIFYPEER => true,
            ]);
            curl_multi_add_handle($mh, $ch);
            $handles[$k] = $ch;
        }

        $running = null;
        do {
            $status = curl_multi_exec($mh, $running);
            if ($running) {
                curl_multi_select($mh, 0.05);
            }
        } while ($running > 0 && $status == CURLM_OK);

        $results = [];
        foreach ($handles as $k => $ch) {
            $responseBody = curl_multi_getcontent($ch);
            $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_multi_remove_handle($mh, $ch);
            curl_close($ch);

            $parsed = null;
            if ($statusCode === 200 && ! empty($responseBody)) {
                $json = json_decode($responseBody, true);
                $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
                $data = json_decode($text, true);
                if (is_array($data) && (! empty($data['document_type']) || ! empty($data['pages']))) {
                    $parsed = $data;
                }
            } else {
                Log::warning("Gemini parallel scan returned status {$statusCode}", ['body' => substr($responseBody ?: '', 0, 500)]);
            }

            // Fallback to single classify if parallel failed
            if (! $parsed) {
                $item = $filesList[$k];
                $parsed = $this->classifyDocumentWithGemini($item['file_base64'], $item['mime_type'], $apiKey, $item['orig_name']);
            }

            $results[$k] = $parsed;
        }
        curl_multi_close($mh);

        return $results;
    }

    /**
     * Build prompt for Gemini document classification and cross-page extraction.
     */
    private function buildClassificationPrompt(string $fileName): string
    {
        return <<<PROMPT
You are an expert overseas recruitment documentation specialist analyzing candidate credentials from Nepal / South Asia.
Analyze this document file ("{$fileName}").

CRITICAL INSTRUCTION:
This file may be a SINGLE document (image/1-page PDF), OR a MULTI-PAGE PDF containing multiple different documents across its pages (e.g. Page 1: Passport bio-page, Page 2: Passport back page with Address/District/Province, Page 3: GAMCA Medical Fitness Certificate, Page 4: Police Clearance, Page 5: Photo or Trade Certificate).

Inspect ALL pages thoroughly.
For a multi-page PDF, return exactly one entry per physical page with its 1-based page_number. Use only the exact document type codes listed below. A CV and an attestation sheet are "other" unless the page itself contains the actual passport, police report, or another listed document. A standalone portrait photograph is "photo" even when embedded in a PDF. Read passport details from the passport page, including its machine-readable zone.

1. Document Classification:
Classify what document(s) exist. If this document has multiple pages containing different documents, list EACH page in the "pages" array!
Possible Document Types:
- "passport": Original Passport (photo bio-page or full passport copy)
- "photo": Passport Size Photograph of candidate
- "police_report": Police Clearance Certificate / Police Character Report
- "medical_report": GAMCA / Medical Fitness Certificate / Lab Examination
- "driving_license": Driving License (Heavy / Light / Motorcycle)
- "trade_certificate": Professional / Trade Test Certificate / Skill Training (e.g. Mason, Electrician, Plumber, Welder, Carpenter, Driver, Scaffolder, Security Guard, Steel Fixer)
- "academic_certificate": School / High School / SLC / SEE / College Certificate
- "experience_certificate": Work Experience Letter / Testimonial
- "other": Any other document

2. Extract and Aggregate ALL Candidate Information across ALL pages:
- first_name, middle_name, last_name
- passport_number
- date_of_birth (YYYY-MM-DD)
- gender (male or female)
- passport_issue_date (YYYY-MM-DD)
- passport_expiry_date (YYYY-MM-DD)
- passport_issue_place (DAO / City)
- district (Permanent district - check passport back page, citizenship, or address)
- province (Permanent province)
- address (Full address / Municipality / Ward)
- phone (Phone / Mobile number if found)
- email (Email address if found)
- Only use the candidate's personal phone or email when clearly shown on a candidate CV, bio-data, or passport page. Never use contact details belonging to a medical center, police office, employer, school, or other issuing institution.
- medical_status (fit, unfit, or pending - from medical fitness page)
- expiry_date (For medical reports, driving license, police report, or passport: YYYY-MM-DD)
- trade_title (e.g. Mason, Electrician, Plumber, Welder, Driver, Security Guard)
- experience_details (Work experience, skills, training, or remarks)

Return ONLY a valid JSON object:
{
    "document_type": "primary document type or 'dossier_bundle' if multiple pages",
    "is_multipage": true or false,
    "total_pages": 1,
    "summary": "1-sentence summary of the document or multi-page bundle",
    "expiry_date": "YYYY-MM-DD or null",
    "status": "FIT or UNFIT or null",
    "pages": [
        {
            "page_number": 1,
            "document_type": "passport|photo|police_report|medical_report|driving_license|trade_certificate|academic_certificate|experience_certificate|other",
            "summary": "Summary of this specific page",
            "expiry_date": "YYYY-MM-DD or null",
            "status": "FIT or UNFIT or null",
            "extracted_data": {
                "first_name": "",
                "middle_name": "",
                "last_name": "",
                "passport_number": "",
                "date_of_birth": "",
                "gender": "",
                "passport_issue_date": "",
                "passport_expiry_date": "",
                "passport_issue_place": "",
                "district": "",
                "province": "",
                "address": "",
                "phone": "",
                "email": "",
                "medical_status": "",
                "trade_title": "",
                "experience_details": ""
            }
        }
    ],
    "candidate_details": {
        "first_name": "",
        "middle_name": "",
        "last_name": "",
        "passport_number": "",
        "date_of_birth": "",
        "gender": "",
        "passport_issue_date": "",
        "passport_expiry_date": "",
        "passport_issue_place": "",
        "district": "",
        "province": "",
        "address": "",
        "phone": "",
        "email": "",
        "medical_status": "",
        "trade_title": "",
        "experience_details": ""
    }
}
PROMPT;
    }

    /**
     * Multimodal document classification via Google Gemini Flash.
     * Supports both single documents and multi-page PDFs with different documents across pages.
     */
    private function classifyDocumentWithGemini(string $fileData, string $mimeType, string $apiKey, string $fileName): ?array
    {
        $prompt = $this->buildClassificationPrompt($fileName);
        $models = ['gemini-2.5-flash', 'gemini-3.1-flash-lite'];
        $failureReason = null;

        foreach ($models as $model) {
            try {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
                $payload = [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                                [
                                    'inline_data' => [
                                        'mime_type' => $mimeType,
                                        'data' => $fileData,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'response_mime_type' => 'application/json',
                        'temperature' => 0.1,
                    ],
                ];

                if (app()->runningUnitTests()) {
                    $response = Http::timeout(25)->post($url, $payload);
                    $statusCode = $response->status();
                    $responseBody = $response->body();
                } else {
                    $ch = curl_init($url);
                    curl_setopt_array($ch, [
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_POST => true,
                        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                        CURLOPT_POSTFIELDS => json_encode($payload),
                        CURLOPT_TIMEOUT => 40,
                        CURLOPT_SSL_VERIFYPEER => true,
                    ]);
                    $responseBody = curl_exec($ch);
                    $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                }

                if ($statusCode === 200 && ! empty($responseBody)) {
                    $json = json_decode($responseBody, true);
                    $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
                    $data = json_decode($text, true);

                    if (is_array($data) && (! empty($data['document_type']) || ! empty($data['pages']))) {
                        return $data;
                    }
                } elseif ($statusCode === 429) {
                    Log::warning('Gemini dossier classification rate limited', ['model' => $model]);
                    $failureReason = 'Gemini has reached its request limit. Try OCR again later, or select each Filing Slot and enter candidate details manually.';
                } else {
                    Log::warning('Gemini dossier classification failed', ['model' => $model, 'status' => $statusCode]);
                    $failureReason ??= 'AI OCR is temporarily unavailable. Try OCR again later, or select each Filing Slot and enter candidate details manually.';
                }
            } catch (\Throwable $e) {
                Log::warning("Gemini dossier scan failed on {$model}", ['error' => $e->getMessage()]);
                $failureReason ??= 'AI OCR is temporarily unavailable. Try OCR again later, or select each Filing Slot and enter candidate details manually.';
            }
        }

        $this->lastDossierError ??= $failureReason ?? 'AI OCR is temporarily unavailable. Try OCR again later, or select each Filing Slot and enter candidate details manually.';

        return null;
    }

    /**
     * Fallback filename-based classification.
     */
    private function heuristicClassification(string $fileName, string $ext): array
    {
        $fn = strtolower($fileName);
        $type = 'other';
        $summary = "Document: {$fileName}";

        if (str_contains($fn, 'pass') || str_contains($fn, 'pp')) {
            $type = 'passport';
            $summary = 'Passport Copy';
        } elseif (str_contains($fn, 'photo') || str_contains($fn, 'pic') || str_contains($fn, 'image')) {
            $type = 'photo';
            $summary = 'Passport Size Photo';
        } elseif (str_contains($fn, 'med') || str_contains($fn, 'fit') || str_contains($fn, 'gamca') || str_contains($fn, 'health') || str_contains($fn, 'blood')) {
            $type = 'medical_report';
            $summary = 'Medical Report';
        } elseif (str_contains($fn, 'polic') || str_contains($fn, 'clear') || str_contains($fn, 'pcc') || str_contains($fn, 'cid')) {
            $type = 'police_report';
            $summary = 'Police Clearance Certificate';
        } elseif (str_contains($fn, 'licen') || str_contains($fn, 'driv')) {
            $type = 'driving_license';
            $summary = 'Driving License';
        } elseif (str_contains($fn, 'trade') || str_contains($fn, 'skill') || str_contains($fn, 'train')) {
            $type = 'trade_certificate';
            $summary = 'Trade / Skill Certificate';
        } elseif (str_contains($fn, 'exp') || str_contains($fn, 'work')) {
            $type = 'experience_certificate';
            $summary = 'Experience Certificate';
        } elseif (str_contains($fn, 'acad') || str_contains($fn, 'slc') || str_contains($fn, 'school') || str_contains($fn, 'cert')) {
            $type = 'academic_certificate';
            $summary = 'Academic Certificate';
        }

        return [
            'document_type' => $type,
            'confidence' => 0.7,
            'summary' => $summary,
            'candidate_details' => [],
        ];
    }

    private function formatFileSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1).' MB';
        }

        return round($bytes / 1024, 0).' KB';
    }

    private function getIconForDocType(string $type): string
    {
        return match ($type) {
            'passport' => '🛂',
            'photo' => '👤',
            'medical_report' => '🩺',
            'police_report' => '👮',
            'driving_license' => '🚗',
            'trade_certificate' => '🛠️',
            'academic_certificate' => '🎓',
            'experience_certificate' => '💼',
            default => '📄',
        };
    }
}
