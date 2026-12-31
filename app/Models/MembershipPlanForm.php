<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipPlanForm extends Model
{
    use HasFactory;

    protected $table = 'membership_plan_forms';

    protected $fillable = [
        'membership_plan_id',
        'membership_form_id',
        'country_id',
        'is_mandatory',
        'sort_order',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'sort_order'   => 'integer',
    ];

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function membershipPlan(): BelongsTo
    {
        return $this->plan();
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(MembershipForm::class, 'membership_form_id');
    }

    public function membershipForm(): BelongsTo
    {
        return $this->form();
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
