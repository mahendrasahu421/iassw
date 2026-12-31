<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipCountryPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_plan_id',
        'country_id',
        'price',
        'registration_fee',
        'is_enabled',
    ];

    protected $casts = [
        'price'            => 'decimal:2',
        'registration_fee' => 'decimal:2',
        'is_enabled'       => 'boolean',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
