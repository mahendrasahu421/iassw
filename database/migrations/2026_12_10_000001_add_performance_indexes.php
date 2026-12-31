<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = [
            ['iassw_posts', 'idx_iassw_posts_status_type_date', 'ALTER TABLE `iassw_posts` ADD INDEX `idx_iassw_posts_status_type_date` (`post_status`(20), `post_type`(20), `post_date`)'],
            ['iassw_postmeta', 'idx_iassw_postmeta_post_key', 'ALTER TABLE `iassw_postmeta` ADD INDEX `idx_iassw_postmeta_post_key` (`post_id`, `meta_key`(191))'],
            ['contents', 'idx_contents_type_pub_sort', 'ALTER TABLE `contents` ADD INDEX `idx_contents_type_pub_sort` (`type`, `published`, `sort`)'],
            ['navigation_items', 'idx_nav_loc_parent_active', 'ALTER TABLE `navigation_items` ADD INDEX `idx_nav_loc_parent_active` (`location`, `parent_id`, `is_active`, `sort_order`)'],
        ];

        // Allow ALTER TABLE on legacy WordPress tables that use '0000-00-00 00:00:00' datetime defaults
        $origMode = DB::selectOne('SELECT @@SESSION.sql_mode AS m')->m ?? '';
        DB::statement("SET SESSION sql_mode = ''");

        try {
            foreach ($indexes as [$table, $name, $sql]) {
                if (!Schema::hasTable($table)) continue;
                $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$name]);
                if (empty($exists)) {
                    DB::statement($sql);
                }
            }
        } finally {
            if ($origMode !== '') {
                DB::statement('SET SESSION sql_mode = ?', [$origMode]);
            }
        }
    }

    public function down(): void
    {
        $indexes = [
            ['iassw_posts', 'idx_iassw_posts_status_type_date'],
            ['iassw_postmeta', 'idx_iassw_postmeta_post_key'],
            ['contents', 'idx_contents_type_pub_sort'],
            ['navigation_items', 'idx_nav_loc_parent_active'],
        ];
        foreach ($indexes as [$table, $name]) {
            if (!Schema::hasTable($table)) continue;
            $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$name]);
            if (!empty($exists)) {
                DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$name}`");
            }
        }
    }
};
