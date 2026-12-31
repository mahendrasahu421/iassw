<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupService
{
    protected string $backupDir;

    public function __construct()
    {
        $this->backupDir = storage_path('app/backups');
        if (!File::exists($this->backupDir)) {
            File::makeDirectory($this->backupDir, 0755, true);
        }
    }

    /**
     * Create a complete SQL database backup.
     */
    public function createBackup(): array
    {
        $databaseName = config('database.connections.mysql.database');
        $timestamp = date('Y-m-d_H-i-s');
        $filename = "iassw_backup_{$databaseName}_{$timestamp}.sql";
        $filePath = $this->backupDir . DIRECTORY_SEPARATOR . $filename;

        // Try fast native mysqldump first
        $mysqldump = $this->findMysqldumpPath();
        if ($mysqldump) {
            $user = config('database.connections.mysql.username');
            $pass = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host', '127.0.0.1');
            $port = config('database.connections.mysql.port', '3306');

            $cmd = sprintf(
                '"%s" --user=%s %s --host=%s --port=%s --quick --single-transaction --add-drop-table %s --result-file="%s"',
                $mysqldump,
                escapeshellarg($user),
                !empty($pass) ? '--password=' . escapeshellarg($pass) : '',
                escapeshellarg($host),
                escapeshellarg($port),
                escapeshellarg($databaseName),
                $filePath
            );

            exec($cmd, $cmdOutput, $exitCode);

            if ($exitCode === 0 && file_exists($filePath) && filesize($filePath) > 0) {
                $size = filesize($filePath);
                $now = date('Y-m-d H:i:s');
                Setting::set('backup_last_run', $now, 'system', 'text', 'Last Backup Generated');
                $stats = $this->getDatabaseStats();

                return [
                    'filename'       => $filename,
                    'path'           => $filePath,
                    'size'           => $size,
                    'size_formatted' => $this->formatBytes($size),
                    'tables_count'   => $stats['table_count'],
                    'rows_count'     => $stats['total_rows'],
                    'created_at'     => $now,
                ];
            }
        }

        // Fallback: Pure PHP streaming generator
        return $this->createBackupViaPdo($filePath, $filename, $databaseName);
    }

    /**
     * Fallback pure PHP exporter using PDO.
     */
    protected function createBackupViaPdo(string $filePath, string $filename, string $databaseName): array
    {
        $handle = fopen($filePath, 'w');
        if (!$handle) {
            throw new \RuntimeException("Unable to open backup file for writing at: {$filePath}");
        }

        $now = date('Y-m-d H:i:s');
        fwrite($handle, "-- ========================================================\n");
        fwrite($handle, "-- IASSW AIETS Database Backup (PDO Engine)\n");
        fwrite($handle, "-- Created: {$now}\n");
        fwrite($handle, "-- Database: {$databaseName}\n");
        fwrite($handle, "-- ========================================================\n\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n");
        fwrite($handle, "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n");
        fwrite($handle, "START TRANSACTION;\n");
        fwrite($handle, "SET time_zone = \"+00:00\";\n\n");

        $tables = DB::select('SHOW TABLES');
        $keyName = 'Tables_in_' . $databaseName;

        $totalTables = 0;
        $totalRows = 0;

        foreach ($tables as $tObj) {
            $table = $tObj->$keyName ?? array_values((array) $tObj)[0];
            $totalTables++;

            fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");
            $createRes = DB::select("SHOW CREATE TABLE `{$table}`");
            $createSql = $createRes[0]->{'Create Table'} ?? '';
            fwrite($handle, $createSql . ";\n\n");

            // Dump data
            $rows = DB::table($table)->get();
            if ($rows->isNotEmpty()) {
                fwrite($handle, "INSERT INTO `{$table}` VALUES \n");
                $lines = [];
                foreach ($rows as $row) {
                    $totalRows++;
                    $values = [];
                    foreach ((array) $row as $val) {
                        if (is_null($val)) {
                            $values[] = 'NULL';
                        } elseif (is_numeric($val) && !is_string($val)) {
                            $values[] = $val;
                        } else {
                            $values[] = "'" . addslashes((string) $val) . "'";
                        }
                    }
                    $lines[] = "(" . implode(', ', $values) . ")";
                }
                fwrite($handle, implode(",\n", $lines) . ";\n\n");
            }
        }

        fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
        fwrite($handle, "COMMIT;\n");
        fclose($handle);

        $size = filesize($filePath);
        Setting::set('backup_last_run', $now, 'system', 'text', 'Last Backup Generated');

        return [
            'filename'       => $filename,
            'path'           => $filePath,
            'size'           => $size,
            'size_formatted' => $this->formatBytes($size),
            'tables_count'   => $totalTables,
            'rows_count'     => $totalRows,
            'created_at'     => $now,
        ];
    }

    /**
     * Find path to mysqldump binary.
     */
    protected function findMysqldumpPath(): ?string
    {
        $commonPaths = [
            'C:\xampp\mysql\bin\mysqldump.exe',
            'C:\wamp64\bin\mysql\mysql*\bin\mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
        ];

        foreach ($commonPaths as $p) {
            $matched = glob($p);
            if (!empty($matched) && is_file($matched[0])) {
                return $matched[0];
            }
        }

        $output = [];
        $exitCode = -1;
        @exec('mysqldump --version', $output, $exitCode);
        if ($exitCode === 0) {
            return 'mysqldump';
        }

        return null;
    }

    /**
     * List all existing database backup files.
     */
    public function listBackups(): array
    {
        $files = File::glob($this->backupDir . DIRECTORY_SEPARATOR . '*.sql');
        $backups = [];

        foreach ($files as $filePath) {
            $filename = basename($filePath);
            $size = filesize($filePath);
            $mtime = filemtime($filePath);

            $backups[] = [
                'filename'       => $filename,
                'path'           => $filePath,
                'size_bytes'     => $size,
                'size_formatted' => $this->formatBytes($size),
                'created_at'     => date('d/m/y H:i:s', $mtime),
                'timestamp'      => $mtime,
            ];
        }

        // Sort by newest first
        usort($backups, fn($a, $b) => $b['timestamp'] <=> $a['timestamp']);

        return $backups;
    }

    /**
     * Download a specific backup file.
     */
    public function downloadBackup(string $filename): BinaryFileResponse
    {
        $safeName = basename($filename);
        $filePath = $this->backupDir . DIRECTORY_SEPARATOR . $safeName;

        if (!File::exists($filePath)) {
            abort(404, 'Backup file not found.');
        }

        return response()->download($filePath, $safeName, [
            'Content-Type' => 'application/sql',
        ]);
    }

    /**
     * Delete a backup file.
     */
    public function deleteBackup(string $filename): bool
    {
        $safeName = basename($filename);
        $filePath = $this->backupDir . DIRECTORY_SEPARATOR . $safeName;

        if (File::exists($filePath)) {
            return File::delete($filePath);
        }

        return false;
    }

    /**
     * Get database summary statistics.
     */
    public function getDatabaseStats(): array
    {
        $dbName = config('database.connections.mysql.database');

        $stats = DB::selectOne("
            SELECT 
                COUNT(*) as table_count,
                COALESCE(SUM(TABLE_ROWS), 0) as total_rows,
                COALESCE(SUM(DATA_LENGTH + INDEX_LENGTH), 0) as total_bytes
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = ?
        ", [$dbName]);

        $versionRes = DB::selectOne("SELECT VERSION() as version");

        return [
            'database_name' => $dbName,
            'mysql_version' => $versionRes->version ?? 'Unknown',
            'table_count'   => (int) ($stats->table_count ?? 0),
            'total_rows'    => (int) ($stats->total_rows ?? 0),
            'size_bytes'    => (int) ($stats->total_bytes ?? 0),
            'size_mb'       => round(($stats->total_bytes ?? 0) / (1024 * 1024), 2),
            'size_human'    => $this->formatBytes((int) ($stats->total_bytes ?? 0)),
        ];
    }

    /**
     * Format bytes into readable string.
     */
    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
