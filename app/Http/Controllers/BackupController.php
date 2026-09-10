<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    /**
     * Display the disaster recovery & backup management dashboard.
     */
    public function index(): View
    {
        $this->authorizeAccess();

        $dbDir = storage_path('app/backups/db');
        $docsDir = storage_path('app/backups/docs');

        $dbBackups = $this->scanDirectory($dbDir, ['sqlite', 'sql']);
        $docBackups = $this->scanDirectory($docsDir, ['zip']);

        $totalBackupBytes = array_sum(array_column($dbBackups, 'size_bytes')) + array_sum(array_column($docBackups, 'size_bytes'));

        $stats = [
            'db_backups_count' => count($dbBackups),
            'doc_backups_count' => count($docBackups),
            'total_size_formatted' => $this->formatBytes($totalBackupBytes),
            'last_db_backup' => ! empty($dbBackups) ? $dbBackups[0]['created_at'] : null,
            'last_doc_backup' => ! empty($docBackups) ? $docBackups[0]['created_at'] : null,
        ];

        return view('safety.backups', compact('dbBackups', 'docBackups', 'stats'));
    }

    /**
     * Trigger a new database backup snapshot.
     */
    public function createDatabaseBackup(Request $request): RedirectResponse
    {
        $this->authorizeAccess();

        $description = $request->input('description', 'Manual backup from dashboard');
        $exitCode = Artisan::call('inspire:backup-db', [
            '--description' => $description,
        ]);

        if ($exitCode === 0) {
            return back()->with('success', 'Database backup snapshot generated successfully.');
        }

        return back()->with('error', 'Failed to generate database backup: '.Artisan::output());
    }

    /**
     * Trigger a new candidate documents archive backup.
     */
    public function createDocumentsBackup(Request $request): RedirectResponse
    {
        $this->authorizeAccess();

        $exitCode = Artisan::call('inspire:backup-docs', [
            '--google-drive' => $request->boolean('google_drive'),
        ]);

        if ($exitCode === 0) {
            return back()->with('success', 'Candidate documents backup archive created successfully.');
        }

        return back()->with('error', 'Failed to package documents backup archive. Check system error logs.');
    }

    /**
     * Run disaster recovery test against a snapshot.
     */
    public function testRestore(string $filename): RedirectResponse
    {
        $this->authorizeAccess();

        $cleanFilename = basename($filename);
        $exitCode = Artisan::call('inspire:test-restore', [
            'filename' => $cleanFilename,
        ]);

        $output = Artisan::output();

        if ($exitCode === 0) {
            return back()->with('success', "Disaster recovery test PASSED for {$cleanFilename}. Snapshot integrity verified.");
        }

        return back()->with('error', "Disaster recovery test FAILED for {$cleanFilename}: {$output}");
    }

    /**
     * Download a backup file securely.
     */
    public function download(string $type, string $filename): BinaryFileResponse
    {
        $this->authorizeAccess();

        $cleanFilename = basename($filename);
        $subDir = $type === 'db' ? 'db' : 'docs';
        $filePath = storage_path("app/backups/{$subDir}/{$cleanFilename}");

        if (! File::exists($filePath)) {
            abort(404, 'Backup file not found.');
        }

        AuditLog::record(
            'backup.downloaded',
            "Downloaded backup archive: {$cleanFilename} ({$type})"
        );

        return response()->download($filePath, $cleanFilename);
    }

    /**
     * Delete an old backup file (Superuser only).
     */
    public function destroy(string $type, string $filename): RedirectResponse
    {
        if (! auth()->user()->isSuperuser()) {
            abort(403, 'Deleting backup snapshots requires Superuser authority.');
        }

        $cleanFilename = basename($filename);
        $subDir = $type === 'db' ? 'db' : 'docs';
        $filePath = storage_path("app/backups/{$subDir}/{$cleanFilename}");
        $metaPath = "{$filePath}.json";

        if (File::exists($filePath)) {
            File::delete($filePath);
        }
        if (File::exists($metaPath)) {
            File::delete($metaPath);
        }

        AuditLog::record(
            'backup.deleted',
            "Deleted backup archive: {$cleanFilename} ({$type})"
        );

        return back()->with('success', "Backup file {$cleanFilename} deleted successfully.");
    }

    /**
     * Scan directory for backup files and metadata.
     *
     * @param  list<string>  $extensions
     */
    protected function scanDirectory(string $path, array $extensions): array
    {
        if (! File::isDirectory($path)) {
            return [];
        }

        $results = [];
        $files = File::files($path);

        foreach ($files as $file) {
            $ext = $file->getExtension();
            if (in_array(strtolower($ext), $extensions, true)) {
                $filename = $file->getFilename();
                $metaFile = "{$path}/{$filename}.json";
                $metadata = [];
                if (File::exists($metaFile)) {
                    $metadata = json_decode((string) File::get($metaFile), true) ?? [];
                }

                $size = $file->getSize();

                $results[] = [
                    'filename' => $filename,
                    'size_bytes' => $size,
                    'size_formatted' => $this->formatBytes($size),
                    'created_at' => Carbon::createFromTimestamp($file->getMTime()),
                    'metadata' => $metadata,
                ];
            }
        }

        usort($results, fn ($a, $b) => $b['created_at']->timestamp <=> $a['created_at']->timestamp);

        return $results;
    }

    /**
     * Format bytes to readable string.
     */
    protected function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2).' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2).' KB';
        }

        return $bytes.' B';
    }

    /**
     * Authorize access for Head or Superuser.
     */
    protected function authorizeAccess(): void
    {
        if (! auth()->user()->hasRole([User::ROLE_HEAD, User::ROLE_SUPERUSER])) {
            abort(403, 'Unauthorized. Access to safety backup management requires Executive Management authority.');
        }
    }
}
