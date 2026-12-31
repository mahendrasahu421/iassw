<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('membership_discounts')) {
            Schema::create('membership_discounts', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('title', 150);
                $table->string('offer_type', 30)->default('promo_code')->index(); // promo_code, group_student, bulk_school, student_referral, early_bird
                $table->string('discount_type', 20)->default('percentage'); // percentage, fixed
                $table->decimal('discount_value', 10, 2)->default(0);
                $table->decimal('min_amount', 10, 2)->nullable();
                $table->decimal('max_discount', 10, 2)->nullable();
                $table->unsignedBigInteger('membership_plan_id')->nullable()->index();
                $table->integer('min_group_size')->nullable();
                $table->date('starts_at')->nullable();
                $table->date('expires_at')->nullable();
                $table->integer('max_uses')->nullable();
                $table->integer('used_count')->default(0);
                $table->boolean('show_on_frontend')->default(false);
                $table->boolean('is_active')->default(true);
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('membership_applications')) {
            Schema::table('membership_applications', function (Blueprint $table) {
                if (!Schema::hasColumn('membership_applications', 'discount_id')) {
                    $table->unsignedBigInteger('discount_id')->nullable()->after('applied_reg_fee')->index();
                }
                if (!Schema::hasColumn('membership_applications', 'discount_code')) {
                    $table->string('discount_code', 50)->nullable()->after('discount_id');
                }
                if (!Schema::hasColumn('membership_applications', 'discount_amount')) {
                    $table->decimal('discount_amount', 10, 2)->default(0)->after('discount_code');
                }
            });
        }

        // Seed default IASSW Discounts & Offers idempotently
        $studentPlanId = Schema::hasTable('membership_plans')
            ? DB::table('membership_plans')->where('slug', 'like', '%student%')->value('id')
            : null;
        $schoolPlanId = Schema::hasTable('membership_plans')
            ? DB::table('membership_plans')->where('slug', 'like', '%school%')->value('id')
            : null;

        $defaults = [
            [
                'code'               => 'SCHOOLBULK25',
                'title'              => 'School Bulk Membership Discount (25% Off)',
                'offer_type'         => 'bulk_school',
                'discount_type'      => 'percentage',
                'discount_value'     => 25.00,
                'membership_plan_id' => $schoolPlanId,
                'min_group_size'     => 10,
                'show_on_frontend'   => true,
                'is_active'          => true,
                'description'        => 'Official 25% institutional bulk membership discount for national school associations (e.g. Japan 118+ schools).',
            ],
            [
                'code'               => 'STUDENTGRP15',
                'title'              => 'Group Student Cohort Offer (5–14 Students)',
                'offer_type'         => 'group_student',
                'discount_type'      => 'percentage',
                'discount_value'     => 15.00,
                'membership_plan_id' => $studentPlanId,
                'min_group_size'     => 5,
                'show_on_frontend'   => true,
                'is_active'          => true,
                'description'        => '15% group discount when 5–14 verified social work students enroll together.',
            ],
            [
                'code'               => 'STUDENTGRP20',
                'title'              => 'Group Student Department Offer (15–49 Students)',
                'offer_type'         => 'group_student',
                'discount_type'      => 'percentage',
                'discount_value'     => 20.00,
                'membership_plan_id' => $studentPlanId,
                'min_group_size'     => 15,
                'show_on_frontend'   => true,
                'is_active'          => true,
                'description'        => '20% group discount for university department student batches of 15–49 students.',
            ],
            [
                'code'               => 'STUDENTGRP25',
                'title'              => 'Group Student University Offer (50+ Students)',
                'offer_type'         => 'group_student',
                'discount_type'      => 'percentage',
                'discount_value'     => 25.00,
                'membership_plan_id' => $studentPlanId,
                'min_group_size'     => 50,
                'show_on_frontend'   => true,
                'is_active'          => true,
                'description'        => '25% maximum group discount for large faculties or national student groups of 50+ students.',
            ],
            [
                'code'               => 'REFERRAL50',
                'title'              => 'Student Referral Renewal Discount (5–9 Referrals)',
                'offer_type'         => 'student_referral',
                'discount_type'      => 'percentage',
                'discount_value'     => 50.00,
                'membership_plan_id' => $studentPlanId,
                'min_group_size'     => 5,
                'show_on_frontend'   => false,
                'is_active'          => true,
                'description'        => '50% renewal discount for verified Student Members who refer 5–9 new paid students.',
            ],
        ];

        $now = now();
        foreach ($defaults as $row) {
            if (!DB::table('membership_discounts')->where('code', $row['code'])->exists()) {
                DB::table('membership_discounts')->insert(array_merge($row, [
                    'used_count' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('membership_applications')) {
            Schema::table('membership_applications', function (Blueprint $table) {
                foreach (['discount_amount', 'discount_code', 'discount_id'] as $col) {
                    if (Schema::hasColumn('membership_applications', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
        Schema::dropIfExists('membership_discounts');
    }
};
