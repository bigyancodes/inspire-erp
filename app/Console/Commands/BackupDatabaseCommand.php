<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

#[Signature('inspire:backup-db {--description= : Optional notes for this backup snapshot}')]
#[Description('Create an automated timestamped database snapshot for disaster recovery')]
class BackupDatabaseCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $backupDir = storage_path('app/backups/db');
        if (! File::isDirectory($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
        }

        $connection = config('database.default');
        $timestamp = date('Y_m_d_His').'_'.substr(bin2hex(random_bytes(2)), 0, 4);
        $description = $this->option('description');

        $this->info("Initiating database backup for [{$connection}] connection...");

        try {
            if ($connection === 'sqlite') {
                $dbPath = config('database.connections.sqlite.database');
                $filename = "inspire_db_{$timestamp}.sqlite";
                $targetPath = "{$backupDir}/{$filename}";
                $safeTargetPath = str_replace('\\', '/', $targetPath);

                if (File::exists($targetPath)) {
                    File::delete($targetPath);
                }

                if ($dbPath === ':memory:' || empty($dbPath)) {
                    if (DB::connection()->transactionLevel() > 0) {
                        $this->dumpSqliteTablesDirectly($targetPath);
                    } else {
                        DB::connection()->statement("VACUUM INTO '{$safeTargetPath}'");
                    }
                } elseif (File::exists($dbPath)) {
                    if (DB::connection()->transactionLevel() > 0) {
                        File::copy($dbPath, $targetPath);
                    } else {
                        try {
                            DB::connection()->statement("VACUUM INTO '{$safeTargetPath}'");
                        } catch (\Throwable) {
                            File::copy($dbPath, $targetPath);
                        }
                    }
                } else {
                    $this->error("SQLite database file not found at: {$dbPath}");

                    return self::FAILURE;
                }
            } else {
                // MySQL or generic SQL dump
                $filename = "inspire_db_{$timestamp}.sql";
                $targetPath = "{$backupDir}/{$filename}";

                $this->generateSqlDump($targetPath);
            }

            $sizeBytes = File::size($targetPath);
            $sizeFormatted = $this->formatBytes($sizeBytes);

            $this->info("Database snapshot successfully written: {$filename} ({$sizeFormatted})");

            // Write metadata file
            $meta = [
                'filename' => $filename,
                'connection' => $connection,
                'created_at' => now()->toIso8601String(),
                'size_bytes' => $sizeBytes,
                'size_formatted' => $sizeFormatted,
                'description' => $description,
            ];
            File::put("{$targetPath}.json", json_encode($meta, JSON_PRETTY_PRINT));

            AuditLog::record(
                'backup.db_created',
                "Database backup snapshot generated: {$filename} ({$sizeFormatted})".($description ? " — {$description}" : ''),
                null,
                null,
                $meta
            );

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error("Database backup failed: {$e->getMessage()}");

            AuditLog::record(
                'backup.db_failed',
                "Database backup failed: {$e->getMessage()}"
            );

            return self::FAILURE;
        }
    }

    /**
     * Copy SQLite tables and rows directly into a new target SQLite file.
     */
    protected function dumpSqliteTablesDirectly(string $targetPath): void
    {
        $targetPdo = new \PDO("sqlite:{$targetPath}");
        $targetPdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

        $tables = DB::select("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
        foreach ($tables as $t) {
            if (! empty($t->sql)) {
                $targetPdo->exec($t->sql);
                $rows = DB::table($t->name)->get();
                foreach ($rows as $r) {
                    $rowArray = (array) $r;
                    if (! empty($rowArray)) {
                        $cols = array_keys($rowArray);
                        $placeholders = implode(',', array_fill(0, count($cols), '?'));
                        $sql = "INSERT INTO `{$t->name}` (`".implode('`,`', $cols)."`) VALUES ({$placeholders})";
                        $stmt = $targetPdo->prepare($sql);
                        $stmt->execute(array_values($rowArray));
                    }
                }
            }
        }
    }

    /**
     * Generate standard SQL dump for MySQL / generic databases.
     */
    protected function generateSqlDump(string $targetPath): void
    {
        $handle = fopen($targetPath, 'w');
        if (! $handle) {
            throw new \RuntimeException("Unable to open target file for writing: {$targetPath}");
        }

        fwrite($handle, "-- Inspire ERP Database Snapshot\n");
        fwrite($handle, '-- Generated: '.date('Y-m-d H:i:s')."\n\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n\n");

        $tables = DB::connection()->getDoctrineSchemaManager()->listTableNames();

        foreach ($tables as $table) {
            fwrite($handle, "-- Table structure for `{$table}`\n");
            fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");

            // Schema
            $createTable = DB::select("SHOW CREATE TABLE `{$table}`");
            if (! empty($createTable)) {
                $createSql = ((array) $createTable[0])['Create Table'] ?? null;
                if ($createSql) {
                    fwrite($handle, "{$createSql};\n\n");
                }
            }

            // Data
            $rows = DB::table($table)->get();
            if ($rows->isNotEmpty()) {
                fwrite($handle, "-- Dumping data for `{$table}`\n");
                foreach ($rows as $row) {
                    $rowArray = (array) $row;
                    $columns = array_map(fn ($col) => "`{$col}`", array_keys($rowArray));
                    $values = array_map(function ($val) {
                        if ($val === null) {
                            return 'NULL';
                        }

                        return "'".addslashes((string) $val)."'";
                    }, array_values($rowArray));

                    $insertSql = "INSERT INTO `{$table}` (".implode(', ', $columns).') VALUES ('.implode(', ', $values).");\n";
                    fwrite($handle, $insertSql);
                }
                fwrite($handle, "\n");
            }
        }

        fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($handle);
    }

    /**
     * Format bytes into human readable format.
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
}
