<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipCategoryPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_plan_id',
        'economic_category_id',
        'price',
        'registration_fee',
    ];

    protected $casts = [
        'price'            => 'decimal:2',
        'registration_fee' => 'decimal:2',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function economicCategory(): BelongsTo
    {
        return $this->belongsTo(EconomicCategory::class, 'economic_category_id');
    }
}
