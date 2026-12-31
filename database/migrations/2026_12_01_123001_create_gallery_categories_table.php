<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('gallery_categories')) {
            Schema::create('gallery_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->string('slug', 120)->unique();
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('gallery_items') && !Schema::hasColumn('gallery_items', 'gallery_category_id')) {
            Schema::table('gallery_items', function (Blueprint $table) {
                $table->unsignedBigInteger('gallery_category_id')->nullable()->after('title')->index();
            });
        }

        // Seed default categories idempotently
        $defaults = [
            ['name' => 'Conferences & SWESD', 'description' => 'World conferences, SWESD assemblies, and plenary highlights.', 'sort_order' => 1],
            ['name' => 'Regional Events', 'description' => 'Regional association meetings, dialogues, and cultural showcases.', 'sort_order' => 2],
            ['name' => 'Workshops & Seminars', 'description' => 'Academic workshops, webinars, and faculty development sessions.', 'sort_order' => 3],
            ['name' => 'Leadership & Governance', 'description' => 'Board meetings, executive committees, and presidential visits.', 'sort_order' => 4],
            ['name' => 'General', 'description' => 'General IASSW community and institutional photographs.', 'sort_order' => 5],
        ];

        $now = now();
        foreach ($defaults as $row) {
            $slug = Str::slug($row['name']);
            $exists = DB::table('gallery_categories')->where('slug', $slug)->orWhere('name', $row['name'])->exists();
            if (!$exists) {
                DB::table('gallery_categories')->insert([
                    'name'        => $row['name'],
                    'slug'        => $slug,
                    'description' => $row['description'],
                    'sort_order'  => $row['sort_order'],
                    'is_active'   => true,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
            }
        }

        // Backfill gallery_category_id on any existing gallery_items
        if (Schema::hasTable('gallery_items')) {
            $cats = DB::table('gallery_categories')->pluck('id', 'name');
            foreach ($cats as $name => $catId) {
                DB::table('gallery_items')
                    ->whereNull('gallery_category_id')
                    ->where('category', $name)
                    ->update(['gallery_category_id' => $catId]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('gallery_items') && Schema::hasColumn('gallery_items', 'gallery_category_id')) {
            Schema::table('gallery_items', function (Blueprint $table) {
                $table->dropColumn('gallery_category_id');
            });
        }
        Schema::dropIfExists('gallery_categories');
    }
};
