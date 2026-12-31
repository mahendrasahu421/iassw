<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembershipDiscount extends Model
{
    use HasFactory;

    public const OFFER_TYPES = [
        'promo_code'       => 'Promo / Coupon Code',
        'group_student'    => 'Group Student Offer',
        'bulk_school'      => 'Bulk School Discount',
        'student_referral' => 'Student Referral Reward',
        'early_bird'       => 'Early-Bird / Seasonal Offer',
    ];

    protected $fillable = [
        'code',
        'title',
        'offer_type',
        'discount_type',
        'discount_value',
        'min_amount',
        'max_discount',
        'membership_plan_id',
        'min_group_size',
        'starts_at',
        'expires_at',
        'max_uses',
        'used_count',
        'show_on_frontend',
        'is_active',
        'description',
    ];

    protected $casts = [
        'discount_value'     => 'decimal:2',
        'min_amount'         => 'decimal:2',
        'max_discount'       => 'decimal:2',
        'membership_plan_id' => 'integer',
        'min_group_size'     => 'integer',
        'starts_at'          => 'date',
        'expires_at'         => 'date',
        'max_uses'           => 'integer',
        'used_count'         => 'integer',
        'show_on_frontend'   => 'boolean',
        'is_active'          => 'boolean',
    ];

    public function plan()
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function getOfferTypeLabelAttribute(): string
    {
        return self::OFFER_TYPES[$this->offer_type] ?? ucwords(str_replace('_', ' ', (string) $this->offer_type));
    }

    public function getFormattedValueAttribute(): string
    {
        $val = (float) $this->discount_value;
        $clean = fmod($val, 1.0) === 0.0 ? number_format($val, 0) : number_format($val, 2);
        return $this->discount_type === 'fixed' ? '$' . $clean . ' OFF' : $clean . '% OFF';
    }

    public function getIsCurrentlyValidAttribute(): bool
    {
        if (!$this->is_active) {
            return false;
        }
        $today = now()->startOfDay();
        if ($this->starts_at && $this->starts_at->gt($today)) {
            return false;
        }
        if ($this->expires_at && $this->expires_at->lt($today)) {
            return false;
        }
        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return false;
        }
        return true;
    }

    /**
     * Validate whether this discount can be applied to a given plan and subtotal.
     */
    public function validateFor(?int $planId, float $subtotal): array
    {
        if (!$this->is_active) {
            return ['valid' => false, 'error' => 'This discount code is currently inactive.'];
        }
        $today = now()->startOfDay();
        if ($this->starts_at && $this->starts_at->gt($today)) {
            return ['valid' => false, 'error' => 'This offer starts on ' . $this->starts_at->format('d/m/y') . '.'];
        }
        if ($this->expires_at && $this->expires_at->lt($today)) {
            return ['valid' => false, 'error' => 'This discount code expired on ' . $this->expires_at->format('d/m/y') . '.'];
        }
        if ($this->max_uses !== null && $this->used_count >= $this->max_uses) {
            return ['valid' => false, 'error' => 'This discount code has reached its maximum usage limit.'];
        }
        if ($this->membership_plan_id && $planId && (int) $this->membership_plan_id !== (int) $planId) {
            $planName = $this->plan->name ?? 'a specific membership category';
            return ['valid' => false, 'error' => "This offer is valid only for {$planName}."];
        }
        if ($this->min_amount !== null && $subtotal < (float) $this->min_amount) {
            return ['valid' => false, 'error' => 'Minimum membership fee of $' . number_format((float) $this->min_amount, 2) . ' is required for this offer.'];
        }

        return ['valid' => true, 'error' => null];
    }

    /**
     * Compute exact USD discount amount for a given subtotal.
     */
    public function calculateDiscount(float $subtotal): float
    {
        if ($subtotal <= 0) {
            return 0.0;
        }

        if ($this->discount_type === 'fixed') {
            $disc = (float) $this->discount_value;
        } else {
            $disc = round($subtotal * ((float) $this->discount_value / 100), 2);
            if ($this->max_discount !== null && $disc > (float) $this->max_discount) {
                $disc = (float) $this->max_discount;
            }
        }

        return round(min($disc, $subtotal), 2);
    }
}
