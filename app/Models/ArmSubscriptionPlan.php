<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArmSubscriptionPlan extends Model
{
    protected $table = 'iassw_arm_subscription_plans';
    protected $primaryKey = 'arm_subscription_plan_id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'membership_plan_id',
        'arm_subscription_plan_name',
        'arm_subscription_plan_description',
        'arm_subscription_plan_type',
        'arm_subscription_plan_options',
        'arm_subscription_plan_amount',
        'arm_subscription_plan_status',
        'arm_subscription_plan_role',
        'arm_subscription_plan_post_id',
        'arm_subscription_plan_gift_status',
        'arm_subscription_plan_is_delete',
        'arm_subscription_plan_created_date',
    ];

    protected $casts = [
        'membership_plan_id' => 'integer',
    ];

    /**
     * Parent Membership Plan (ID relationship to membership_plans.id).
     */
    public function membershipPlan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    /**
     * Plan short code (e.g. IMA, IMB, IMC, IM1..IMS).
     */
    public function getPlanCodeAttribute(): string
    {
        $raw = trim((string) $this->arm_subscription_plan_name);
        if (preg_match('/^([A-Z0-9]+)\s*-/', $raw, $m)) {
            return $m[1];
        }
        return 'PLAN-' . $this->arm_subscription_plan_id;
    }

    /**
     * Tier short code (LT5K, B5K10K, GT10K, FLAT).
     */
    public function getTierCodeAttribute(): string
    {
        $name = (string) $this->arm_subscription_plan_name;
        if (str_contains($name, 'LT5K')) {
            return 'LT5K';
        }
        if (str_contains($name, 'B5K10K')) {
            return 'B5K10K';
        }
        if (str_contains($name, 'GT10K')) {
            return 'GT10K';
        }
        return 'FLAT';
    }

    /**
     * Cleaned plan title for frontend display.
     */
    public function getCleanNameAttribute(): string
    {
        $raw = (string) $this->arm_subscription_plan_name;
        // Strip out codes like "IM1 - ", "IMA - ", etc.
        return preg_replace('/^[A-Z0-9]+\s*-\s*/', '', $raw);
    }

    /**
     * GDP Tier label (LT5K, B5K10K, GT10K).
     */
    public function getTierLabelAttribute(): string
    {
        $name = (string) $this->arm_subscription_plan_name;
        if (str_contains($name, 'LT5K')) {
            return 'Low Income (GDP < $5,000)';
        }
        if (str_contains($name, 'B5K10K')) {
            return 'Middle Income (GDP $5,000 - $10,000)';
        }
        if (str_contains($name, 'GT10K')) {
            return 'High Income (GDP > $10,000)';
        }
        return 'Standard Tier';
    }

    /**
     * Category group label — resolved dynamically from linked MembershipPlan (ID relationship).
     */
    public function getCategoryGroupAttribute(): string
    {
        if ($this->membership_plan_id) {
            $plan = $this->relationLoaded('membershipPlan')
                ? $this->getRelation('membershipPlan')
                : $this->membershipPlan()->first();
            if ($plan && !empty($plan->name)) {
                return (string) $plan->name;
            }
        }

        $name = strtolower((string) $this->arm_subscription_plan_name);
        if (str_contains($name, 'school')) {
            return 'School Membership';
        }
        if (str_contains($name, 'life')) {
            return 'Individual Life Membership';
        }
        if (str_contains($name, 'individual')) {
            return 'Individual Membership';
        }
        if (str_contains($name, 'student')) {
            return 'Student Membership';
        }
        if (str_contains($name, 'affiliate')) {
            return 'Affiliate Membership';
        }
        return 'Other';
    }
}
