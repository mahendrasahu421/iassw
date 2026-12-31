<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('iassw_arm_subscription_plans')) {
            return;
        }

        if (!Schema::hasColumn('iassw_arm_subscription_plans', 'membership_plan_id')) {
            Schema::table('iassw_arm_subscription_plans', function (Blueprint $table) {
                $table->unsignedBigInteger('membership_plan_id')
                    ->nullable()
                    ->after('arm_subscription_plan_id')
                    ->index('idx_arm_sub_plans_membership_plan_id');
            });
        }

        // Backfill membership_plan_id for existing rows using membership_plans slugs
        $plansBySlug = DB::table('membership_plans')
            ->whereNull('deleted_at')
            ->pluck('id', 'slug')
            ->toArray();

        $schoolId = $plansBySlug['school-membership'] ?? null;
        $indivId  = $plansBySlug['individual-membership'] ?? null;
        $lifeId   = $plansBySlug['life-membership'] ?? null;
        $affId    = $plansBySlug['affiliate-membership'] ?? null;
        $studId   = $plansBySlug['student-membership'] ?? null;

        $rows = DB::table('iassw_arm_subscription_plans')
            ->whereNull('membership_plan_id')
            ->get(['arm_subscription_plan_id', 'arm_subscription_plan_name']);

        foreach ($rows as $row) {
            $name = strtolower((string) $row->arm_subscription_plan_name);
            $matchedId = null;

            if (str_contains($name, 'school') || str_contains($name, 'institution')) {
                $matchedId = $schoolId;
            } elseif (str_contains($name, 'life')) {
                $matchedId = $lifeId;
            } elseif (str_contains($name, 'individual')) {
                $matchedId = $indivId;
            } elseif (str_contains($name, 'affiliate')) {
                $matchedId = $affId;
            } elseif (str_contains($name, 'student')) {
                $matchedId = $studId;
            }

            if ($matchedId) {
                DB::table('iassw_arm_subscription_plans')
                    ->where('arm_subscription_plan_id', $row->arm_subscription_plan_id)
                    ->update(['membership_plan_id' => $matchedId]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('iassw_arm_subscription_plans') && Schema::hasColumn('iassw_arm_subscription_plans', 'membership_plan_id')) {
            Schema::table('iassw_arm_subscription_plans', function (Blueprint $table) {
                $table->dropIndex('idx_arm_sub_plans_membership_plan_id');
                $table->dropColumn('membership_plan_id');
            });
        }
    }
};
