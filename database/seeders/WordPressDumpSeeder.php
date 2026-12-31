<?php

namespace Database\Seeders;

use Database\Seeders\Support\SqlDumpReader;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Imports ALL data rows from the old IASSW WordPress dump into the tables
 * that were created by the 2026_10_22_* migrations.
 *
 *   1. Put the dump at   database/seeders/sql/iassw_dump.sql
 *      (or set IASSW_SQL_PATH in .env)
 *   2. php artisan migrate
 *   3. php artisan db:seed --class=WordPressDumpSeeder
 *
 * Optional .env flags:
 *   IASSW_TRUNCATE=true      empty each table before inserting (default true, safe to re-run)
 *   IASSW_SKIP_LOGS=false    true = skip big log tables (~1.2M rows of logs, not site content)
 */
class WordPressDumpSeeder extends Seeder
{
    /** Log / cache tables that are not real site content. */
    private const LOG_TABLES = [
        'IASSW_actionscheduler_logs', 'IASSW_actionscheduler_actions', 'IASSW_actionscheduler_claims',
        'IASSW_wsal_metadata', 'IASSW_wsal_occurrences', 'IASSW_postmark_log', 'IASSW_loginizer_logs',
        'IASSW_aioseo_cache', 'IASSW_jetpack_sync_queue', 'IASSW_arm_debug_general_log',
        'IASSW_arm_debug_payment_log', 'IASSW_woocommerce_sessions', 'IASSW_wpmailsmtp_debug_events',
    ];

    public function run(): void
    {
        $path = env('IASSW_SQL_PATH') ?: database_path('seeders/sql/iassw_dump.sql');
        if (! is_file($path)) {
            $this->command->error("SQL dump not found: {$path}");
            return;
        }

        $truncate = filter_var(env('IASSW_TRUNCATE', true), FILTER_VALIDATE_BOOLEAN);
        $skipLogs = filter_var(env('IASSW_SKIP_LOGS', false), FILTER_VALIDATE_BOOLEAN);

        @set_time_limit(0);
        ini_set('memory_limit', '1G');
        DB::disableQueryLog();
        Schema::disableForeignKeyConstraints();

        $reader = new SqlDumpReader($path);
        $done = [];
        $total = 0;

        foreach ($reader->inserts() as $ins) {
            $table = $ins['table'];

            if ($skipLogs && in_array($table, self::LOG_TABLES, true)) {
                continue;
            }
            if (! Schema::hasTable($table)) {
                $this->command->warn("Table {$table} not found (run migrations) - skipped");
                continue;
            }
            if ($truncate && ! isset($done[$table])) {
                DB::table($table)->truncate();
            }
            $done[$table] ??= 0;

            // keep placeholders well under the driver limit (SQLite 999 / MySQL 65535)
            $cols = $ins['columns'];
            $perChunk = max(1, intdiv(900, count($cols)));
            if (config('database.default') === 'mysql' || config('database.default') === 'mariadb') {
                $perChunk = max(1, intdiv(30000, count($cols)));
            }

            // also cap each INSERT at ~512 KB so small max_allowed_packet (XAMPP/WAMP = 1 MB) never fails
            $batch = [];
            $bytes = 0;
            foreach ($ins['rows'] as $row) {
                $batch[] = array_combine($cols, $row);
                $bytes += array_sum(array_map(fn ($v) => $v === null ? 4 : strlen((string) $v), $row)) + 16;
                if (count($batch) >= $perChunk || $bytes >= 524288) {
                    DB::table($table)->insert($batch);
                    $batch = [];
                    $bytes = 0;
                }
            }
            if ($batch) {
                DB::table($table)->insert($batch);
            }

            $n = count($ins['rows']);
            $done[$table] += $n;
            $total += $n;
        }

        Schema::enableForeignKeyConstraints();

        ksort($done);
        foreach ($done as $table => $n) {
            $this->command->line(sprintf('  %-52s %9d rows', $table, $n));
        }
        $this->command->info('Imported ' . number_format($total) . ' rows into ' . count($done) . ' tables.');
    }
}
