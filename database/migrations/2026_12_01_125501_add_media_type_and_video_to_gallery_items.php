<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gallery_items')) {
            Schema::table('gallery_items', function (Blueprint $table) {
                if (!Schema::hasColumn('gallery_items', 'media_type')) {
                    $table->string('media_type', 20)->default('image')->after('category')->index();
                }
                if (!Schema::hasColumn('gallery_items', 'video_url')) {
                    $table->string('video_url', 500)->nullable()->after('image_path');
                }
            });

            // Allow image_path to be nullable for video items (YouTube auto-thumbnail or direct video)
            DB::statement("ALTER TABLE `gallery_items` MODIFY `image_path` VARCHAR(500) NULL");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('gallery_items')) {
            Schema::table('gallery_items', function (Blueprint $table) {
                if (Schema::hasColumn('gallery_items', 'video_url')) {
                    $table->dropColumn('video_url');
                }
                if (Schema::hasColumn('gallery_items', 'media_type')) {
                    $table->dropColumn('media_type');
                }
            });
        }
    }
};
