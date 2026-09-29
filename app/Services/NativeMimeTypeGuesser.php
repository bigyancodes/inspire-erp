<?php

namespace App\Services;

use Symfony\Component\Mime\MimeTypeGuesserInterface;

class NativeMimeTypeGuesser implements MimeTypeGuesserInterface
{
    /**
     * Common extension to MIME type map.
     *
     * @var array<string, string>
     */
    private array $extensionMap = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'bmp' => 'image/bmp',
        'tiff' => 'image/tiff',
        'tif' => 'image/tiff',
        'txt' => 'text/plain',
        'csv' => 'text/csv',
        'rtf' => 'application/rtf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls' => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'ppt' => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'zip' => 'application/zip',
        'json' => 'application/json',
    ];

    /**
     * Indicates whether this guesser is supported in the current environment.
     */
    public function isGuesserSupported(): bool
    {
        return true;
    }

    /**
     * Guess the MIME type of a given file.
     */
    public function guessMimeType(string $path): ?string
    {
        if (! is_file($path) || ! is_readable($path)) {
            return null;
        }

        // 1. Inspect magic bytes for binary files
        $handle = @fopen($path, 'rb');
        if ($handle) {
            $bytes = fread($handle, 32);
            fclose($handle);

            if ($bytes !== false) {
                if (str_starts_with($bytes, '%PDF')) {
                    return 'application/pdf';
                }
                if (str_starts_with($bytes, "\xFF\xD8\xFF")) {
                    return 'image/jpeg';
                }
                if (str_starts_with($bytes, "\x89PNG\x0D\x0A\x1A\x0A")) {
                    return 'image/png';
                }
                if (str_starts_with($bytes, 'GIF87a') || str_starts_with($bytes, 'GIF89a')) {
                    return 'image/gif';
                }
                if (strlen($bytes) >= 12 && str_starts_with($bytes, 'RIFF') && substr($bytes, 8, 4) === 'WEBP') {
                    return 'image/webp';
                }
                if (str_starts_with($bytes, 'BM')) {
                    return 'image/bmp';
                }
            }
        }

        // 2. Fall back to extension mapping
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return $this->extensionMap[$ext] ?? null;
    }
}
