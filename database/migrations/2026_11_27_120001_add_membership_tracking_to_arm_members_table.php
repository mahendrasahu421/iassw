<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('iassw_arm_members')) {
            Schema::table('iassw_arm_members', function (Blueprint $table) {
                if (!Schema::hasColumn('iassw_arm_members', 'is_paid')) {
                    $table->boolean('is_paid')->default(false)->index();
                }
                if (!Schema::hasColumn('iassw_arm_members', 'is_lifetime')) {
                    $table->boolean('is_lifetime')->default(false)->index();
                }
                if (!Schema::hasColumn('iassw_arm_members', 'latest_plan_id')) {
                    $table->unsignedInteger('latest_plan_id')->nullable()->index();
                }
                if (!Schema::hasColumn('iassw_arm_members', 'membership_started_at')) {
                    $table->dateTime('membership_started_at')->nullable();
                }
                if (!Schema::hasColumn('iassw_arm_members', 'membership_expires_at')) {
                    $table->dateTime('membership_expires_at')->nullable()->index();
                }
                if (!Schema::hasColumn('iassw_arm_members', 'last_paid_amount')) {
                    $table->decimal('last_paid_amount', 10, 2)->nullable();
                }
                if (!Schema::hasColumn('iassw_arm_members', 'last_payment_at')) {
                    $table->dateTime('last_payment_at')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('iassw_arm_members')) {
            Schema::table('iassw_arm_members', function (Blueprint $table) {
                $cols = array_filter([
                    'is_paid',
                    'is_lifetime',
                    'latest_plan_id',
                    'membership_started_at',
                    'membership_expires_at',
                    'last_paid_amount',
                    'last_payment_at',
                ], fn ($c) => Schema::hasColumn('iassw_arm_members', $c));

                if ($cols) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
