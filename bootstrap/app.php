<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Services\NativeMimeTypeGuesser;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

if (! class_exists('finfo')) {
    if (! defined('FILEINFO_NONE')) {
        define('FILEINFO_NONE', 0);
    }
    if (! defined('FILEINFO_MIME_TYPE')) {
        define('FILEINFO_MIME_TYPE', 16);
    }
    if (! defined('FILEINFO_MIME')) {
        define('FILEINFO_MIME', 1040);
    }

    class finfo
    {
        public function __construct(public int $flags = FILEINFO_NONE, public ?string $magicFile = null) {}

        public function buffer(string $string, int $flags = FILEINFO_NONE, $context = null): string|false
        {
            return false;
        }

        public function file(string $filename, int $flags = FILEINFO_NONE, $context = null): string|false
        {
            return (new NativeMimeTypeGuesser)->guessMimeType($filename) ?: false;
        }
    }
}

if (! function_exists('finfo_open')) {
    function finfo_open(int $flags = FILEINFO_NONE, ?string $magicFile = null): finfo|false
    {
        return new finfo($flags, $magicFile);
    }

    function finfo_file(finfo $finfo, string $filename, int $flags = FILEINFO_NONE, $context = null): string|false
    {
        return $finfo->file($filename, $flags, $context);
    }

    function finfo_buffer(finfo $finfo, string $string, int $flags = FILEINFO_NONE, $context = null): string|false
    {
        return false;
    }

    function finfo_close(finfo $finfo): bool
    {
        return true;
    }
}

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
