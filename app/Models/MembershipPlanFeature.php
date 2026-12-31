<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipPlanFeature extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_plan_id',
        'title',
        'description',
        'is_highlighted',
        'sort_order',
    ];

    protected $casts = [
        'is_highlighted' => 'boolean',
        'sort_order'     => 'integer',
    ];

    public function getFeatureTextAttribute()
    {
        return $this->attributes['title'] ?? '';
    }

    public function setFeatureTextAttribute($value)
    {
        $this->attributes['title'] = $value;
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }
}
