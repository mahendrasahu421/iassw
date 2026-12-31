<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('home_slides') && !Schema::hasColumn('home_slides', 'images')) {
            Schema::table('home_slides', function (Blueprint $table) {
                $table->json('images')->nullable()->after('image_path');
            });
        }

        // Backfill images JSON from existing image_path for image slides
        if (Schema::hasTable('home_slides') && Schema::hasColumn('home_slides', 'images')) {
            $rows = DB::table('home_slides')->where('media_type', 'image')->get();
            foreach ($rows as $row) {
                if (empty($row->images) && !empty($row->image_path)) {
                    DB::table('home_slides')
                        ->where('id', $row->id)
                        ->update(['images' => json_encode([$row->image_path])]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('home_slides') && Schema::hasColumn('home_slides', 'images')) {
            Schema::table('home_slides', function (Blueprint $table) {
                $table->dropColumn('images');
            });
        }
    }
};
