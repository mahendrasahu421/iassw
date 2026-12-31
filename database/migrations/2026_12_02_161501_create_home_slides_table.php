<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('home_slides')) {
            Schema::create('home_slides', function (Blueprint $table) {
                $table->id();
                $table->string('media_type', 20)->default('image')->index(); // image | video
                $table->string('image_path', 500)->nullable();
                $table->string('video_url', 500)->nullable();
                $table->string('badge_text', 120)->nullable();
                $table->string('title', 200);
                $table->string('title_highlight', 200)->nullable();
                $table->text('subtitle')->nullable();
                $table->string('primary_btn_text', 100)->nullable();
                $table->string('primary_btn_url', 255)->nullable();
                $table->string('secondary_btn_text', 100)->nullable();
                $table->string('secondary_btn_url', 255)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        // Seed the default hero slide idempotently if empty
        if (DB::table('home_slides')->count() === 0) {
            DB::table('home_slides')->insert([
                'media_type'         => 'image',
                'image_path'         => 'images/hero.svg',
                'video_url'          => null,
                'badge_text'         => null,
                'title'              => 'Advancing Global',
                'title_highlight'    => 'Social Work Excellence',
                'subtitle'           => 'Promoting excellence in social work education, research and scholarship in pursuit of a more just and equitable world.',
                'primary_btn_text'   => 'About IASSW',
                'primary_btn_url'    => '/about',
                'secondary_btn_text' => 'Become a Member',
                'secondary_btn_url'  => '/members',
                'sort_order'         => 1,
                'is_active'          => true,
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('home_slides');
    }
};
