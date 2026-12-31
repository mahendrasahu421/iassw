<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Roles table
        if (!Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // 2. Add role column to users table if not exists
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('user')->after('email')->index();
            });
        }

        // 3. Navigation items table (for dynamic menus & role-based visibility)
        if (!Schema::hasTable('navigation_items')) {
            Schema::create('navigation_items', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('url')->nullable();
                $table->foreignId('parent_id')->nullable()->constrained('navigation_items')->nullOnDelete();
                $table->string('location')->default('main')->index(); // 'main' or 'topbar'
                $table->integer('sort_order')->default(0)->index();
                $table->string('icon')->nullable();
                $table->json('roles')->nullable(); // e.g. ["public", "member", "editor", "admin", "superadmin"]
                $table->boolean('is_active')->default(true)->index();
                
                // Page Content
                $table->string('page_title')->nullable();
                $table->string('page_subtitle')->nullable();
                $table->string('hero_badge')->nullable();
                $table->longText('page_content')->nullable();
                
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_items');
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
        Schema::dropIfExists('roles');
    }
};
