<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membership extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'membership_number',
        'user_id',
        'membership_application_id',
        'membership_plan_id',
        'country_id',
        'status',
        'starts_at',
        'expires_at',
        'is_lifetime',
        'voting_eligible',
        'institution_name',
        'delegate_name',
    ];

    protected $casts = [
        'starts_at'       => 'date',
        'expires_at'      => 'date',
        'is_lifetime'     => 'boolean',
        'voting_eligible' => 'boolean',
    ];

    public function getStartDateAttribute()
    {
        return $this->starts_at;
    }

    public function setStartDateAttribute($value)
    {
        $this->attributes['starts_at'] = $value;
    }

    public function getEndDateAttribute()
    {
        return $this->expires_at;
    }

    public function setEndDateAttribute($value)
    {
        $this->attributes['expires_at'] = $value;
    }

    public function membershipPlan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(MembershipApplication::class, 'membership_application_id');
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function isExpired(): bool
    {
        if ($this->is_lifetime) {
            return false;
        }
        return $this->expires_at && $this->expires_at->isPast();
    }

    public static function generateNumber(?MembershipPlan $plan = null, ?Country $country = null, ?string $planNameFallback = null): string
    {
        return \App\Services\MembershipNumberService::generate($plan, $country, $planNameFallback);
    }
}
