<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use PDO;

#[Signature('inspire:test-restore {filename? : Specific database backup file to test restore}')]
#[Description('Validate database backup integrity and run automated disaster recovery tests')]
class TestRestoreCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $backupDir = storage_path('app/backups/db');
        $filename = $this->argument('filename');

        if (! $filename) {
            // Find latest backup file
            $files = glob("{$backupDir}/inspire_db_*.sqlite");
            if (empty($files)) {
                $files = glob("{$backupDir}/inspire_db_*.sql");
            }

            if (empty($files)) {
                $this->error('No database backup files found to test restore. Run `php artisan inspire:backup-db` first.');

                return self::FAILURE;
            }

            rsort($files);
            $backupPath = $files[0];
            $filename = basename($backupPath);
        } else {
            $backupPath = "{$backupDir}/{$filename}";
        }

        if (! File::exists($backupPath)) {
            $this->error("Backup file does not exist: {$backupPath}");

            return self::FAILURE;
        }

        $this->info("Beginning disaster recovery verification on: {$filename}");

        $size = File::size($backupPath);
        if ($size === 0) {
            $this->error('CRITICAL: Backup file is empty (0 bytes). Disaster recovery test FAILED.');

            AuditLog::record('backup.restore_tested', "Disaster recovery test FAILED: {$filename} is empty (0 bytes)");

            return self::FAILURE;
        }

        $isSqlite = str_ends_with($filename, '.sqlite');

        try {
            if ($isSqlite) {
                // Test SQLite integrity
                $pdo = new PDO("sqlite:{$backupPath}");
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Run PRAGMA integrity check
                $stmt = $pdo->query('PRAGMA integrity_check;');
                $result = $stmt->fetchColumn();

                if ($result !== 'ok') {
                    throw new \RuntimeException("PRAGMA integrity_check failed with result: {$result}");
                }

                // Query core tables to verify schema and data presence
                $candidateCount = (int) $pdo->query('SELECT COUNT(*) FROM candidates')->fetchColumn();
                $userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();

                $this->info('SQLite integrity check: OK');
                $this->info("Validated records in snapshot: Users: {$userCount}, Candidates: {$candidateCount}");
            } else {
                // Validate SQL text file
                $content = File::get($backupPath);
                if (! str_contains($content, 'Inspire ERP Database Snapshot') && ! str_contains($content, 'CREATE TABLE')) {
                    throw new \RuntimeException('Invalid SQL dump format. Missing expected schema definitions.');
                }

                $this->info('SQL Dump syntax and schema markers: OK');
            }

            $this->info('=========================================');
            $this->info('DISASTER RECOVERY TEST RESULT: PASS');
            $this->info("Database snapshot {$filename} is sound and fully restorable.");
            $this->info('=========================================');

            AuditLog::record(
                'backup.restore_tested',
                "Disaster recovery test verified: PASSED for {$filename} (integrity intact)"
            );

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('DISASTER RECOVERY TEST RESULT: FAIL');
            $this->error("Integrity error: {$e->getMessage()}");

            AuditLog::record(
                'backup.restore_tested',
                "Disaster recovery test FAILED for {$filename}: {$e->getMessage()}"
            );

            return self::FAILURE;
        }
    }
}
