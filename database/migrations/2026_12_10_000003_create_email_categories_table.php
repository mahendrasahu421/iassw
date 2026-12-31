<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('email_categories')) {
            Schema::create('email_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('slug', 120)->unique();
                $table->string('description', 500)->nullable();
                $table->string('badge_color', 30)->default('#0c4c81');
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('email_templates') && !Schema::hasColumn('email_templates', 'email_category_id')) {
            Schema::table('email_templates', function (Blueprint $table) {
                $table->unsignedBigInteger('email_category_id')->nullable()->after('category')->index();
                $table->foreign('email_category_id')
                    ->references('id')
                    ->on('email_categories')
                    ->nullOnDelete();
            });
        }

        // Seed baseline categories idempotently and backfill email_category_id on existing email_templates
        $defaults = [
            ['slug' => 'certificate', 'name' => 'Membership Certificates', 'description' => 'Official printable Certificate of Membership templates', 'badge_color' => '#0c4c81', 'sort_order' => 1],
            ['slug' => 'membership',  'name' => 'Membership & Welcome',    'description' => 'Welcome emails and official membership confirmation letters', 'badge_color' => '#0284c7', 'sort_order' => 2],
            ['slug' => 'renewal',     'name' => 'Renewals & Reminders',    'description' => 'Renewal confirmations and automated 30-day / 15-day reminders', 'badge_color' => '#16a34a', 'sort_order' => 3],
            ['slug' => 'payment',     'name' => 'Payments & Invoices',     'description' => 'Bank/wire transfer instructions and payment receipt notifications', 'badge_color' => '#d97706', 'sort_order' => 4],
            ['slug' => 'general',     'name' => 'General Announcements',   'description' => 'Association-wide announcements and secretariat communications', 'badge_color' => '#6366f1', 'sort_order' => 5],
            ['slug' => 'custom',      'name' => 'Custom Mailers',          'description' => 'Custom ad-hoc email templates created by administrators', 'badge_color' => '#64748b', 'sort_order' => 6],
        ];

        $now = now();
        $slugToId = [];
        foreach ($defaults as $cat) {
            $existing = DB::table('email_categories')->where('slug', $cat['slug'])->first();
            if ($existing) {
                $slugToId[$cat['slug']] = (int) $existing->id;
            } else {
                $slugToId[$cat['slug']] = (int) DB::table('email_categories')->insertGetId(array_merge($cat, [
                    'is_active'  => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }

        if (Schema::hasTable('email_templates')) {
            $rows = DB::table('email_templates')->whereNull('email_category_id')->get(['id', 'category']);
            foreach ($rows as $row) {
                $cKey = strtolower(trim((string) ($row->category ?? 'custom')));
                $catId = $slugToId[$cKey] ?? ($slugToId['custom'] ?? reset($slugToId));
                DB::table('email_templates')->where('id', $row->id)->update(['email_category_id' => $catId]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('email_templates') && Schema::hasColumn('email_templates', 'email_category_id')) {
            Schema::table('email_templates', function (Blueprint $table) {
                $table->dropForeign(['email_category_id']);
                $table->dropColumn('email_category_id');
            });
        }
        Schema::dropIfExists('email_categories');
    }
};
