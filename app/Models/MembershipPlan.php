<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MembershipPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'tag',
        'description',
        'icon',
        'image',
        'color',
        'billing_frequency',
        'duration_days',
        'base_currency',
        'base_price',
        'registration_fee',
        'is_free',
        'is_featured',
        'is_active',
        'sort_order',
        'voting_rights',
        'rules_text',
        'duration_type',
        'duration_months',
        'display_order',
    ];

    protected $casts = [
        'base_price'       => 'decimal:2',
        'registration_fee' => 'decimal:2',
        'duration_days'    => 'integer',
        'is_free'          => 'boolean',
        'is_featured'      => 'boolean',
        'is_active'        => 'boolean',
        'sort_order'       => 'integer',
    ];

    /**
     * Linked subscription categories / IM-code tiers (iassw_arm_subscription_plans.membership_plan_id).
     */
    public function subscriptionCategories(): HasMany
    {
        return $this->hasMany(ArmSubscriptionPlan::class, 'membership_plan_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order', 'asc');
    }

    public function getDisplayOrderAttribute()
    {
        return $this->attributes['sort_order'] ?? 0;
    }

    public function setDisplayOrderAttribute($value)
    {
        $this->attributes['sort_order'] = $value;
    }

    public function getDurationTypeAttribute()
    {
        return $this->attributes['billing_frequency'] ?? 'yearly';
    }

    public function setDurationTypeAttribute($value)
    {
        $this->attributes['billing_frequency'] = $value;
    }

    public function getDurationMonthsAttribute()
    {
        $days = (int) ($this->attributes['duration_days'] ?? 365);
        return (int) round($days / 30);
    }

    public function setDurationMonthsAttribute($value)
    {
        $this->attributes['duration_days'] = ((int) $value) * 30;
    }

    public function features(): HasMany
    {
        return $this->hasMany(MembershipPlanFeature::class)->orderBy('sort_order', 'asc');
    }

    public function categoryPrices(): HasMany
    {
        return $this->hasMany(MembershipCategoryPrice::class);
    }

    public function countryPrices(): HasMany
    {
        return $this->hasMany(MembershipCountryPrice::class);
    }

    public function planForms(): HasMany
    {
        return $this->hasMany(MembershipPlanForm::class)->orderBy('sort_order', 'asc');
    }

    public function forms(): BelongsToMany
    {
        return $this->belongsToMany(MembershipForm::class, 'membership_plan_forms')
            ->withPivot('country_id', 'is_mandatory', 'sort_order')
            ->withTimestamps();
    }

    public function applications(): HasMany
    {
        return $this->hasMany(MembershipApplication::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    /**
     * Resolve final price for a given country (and its economic category).
     * Priority: 1. Country price -> 2. Economic Category price -> 3. Base price
     */
    public function getPriceForCountry(Country $country): array
    {
        // 1. Country Override
        $countryPrice = $this->countryPrices()
            ->where('country_id', $country->id)
            ->where('is_enabled', true)
            ->first();

        if ($countryPrice) {
            return [
                'price'            => (float) $countryPrice->price,
                'registration_fee' => (float) $countryPrice->registration_fee,
                'total'            => (float) ($countryPrice->price + $countryPrice->registration_fee),
                'currency'         => $this->base_currency,
                'source'           => 'country_override',
                'source_label'     => "Custom Rate for {$country->name}",
            ];
        }

        // 2. Economic Category Price
        $catAssignment = $country->categoryAssignment;
        if ($catAssignment && $catAssignment->economic_category_id) {
            $catPrice = $this->categoryPrices()
                ->where('economic_category_id', $catAssignment->economic_category_id)
                ->first();

            if ($catPrice) {
                $category = $catAssignment->economicCategory;
                return [
                    'price'            => (float) $catPrice->price,
                    'registration_fee' => (float) $catPrice->registration_fee,
                    'total'            => (float) ($catPrice->price + $catPrice->registration_fee),
                    'currency'         => $this->base_currency,
                    'source'           => 'category_tier',
                    'source_label'     => $category ? "{$category->name} Tier" : "Category Rate",
                    'category_id'      => $catAssignment->economic_category_id,
                ];
            }
        }

        // 3. Base Plan Price
        return [
            'price'            => (float) $this->base_price,
            'registration_fee' => (float) $this->registration_fee,
            'total'            => (float) ($this->base_price + $this->registration_fee),
            'currency'         => $this->base_currency,
            'source'           => 'default_base',
            'source_label'     => 'Standard Global Rate',
        ];
    }
}
