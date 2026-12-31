<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MembershipApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'application_number',
        'user_id',
        'membership_plan_id',
        'country_id',
        'state_id',
        'city_id',
        'economic_category_id',
        'form_version_id',
        'currency',
        'applied_base_price',
        'applied_reg_fee',
        'discount_id',
        'discount_code',
        'discount_amount',
        'applied_total_amount',
        'pricing_breakdown',
        'price_source',
        'status',
        'payment_status',
        'first_name',
        'last_name',
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'organization_name',
        'address',
        'state',
        'city',
        'postal_code',
        'rejection_reason',
        'info_requested_notes',
        'admin_notes',
        'submitted_at',
        'approved_at',
        'rejected_at',
    ];

    protected $casts = [
        'applied_base_price'   => 'decimal:2',
        'applied_reg_fee'      => 'decimal:2',
        'applied_total_amount' => 'decimal:2',
        'pricing_breakdown'    => 'array',
        'submitted_at'         => 'datetime',
        'approved_at'          => 'datetime',
        'rejected_at'          => 'datetime',
    ];

    public function getEmailAttribute()
    {
        return $this->attributes['applicant_email'] ?? null;
    }

    public function setEmailAttribute($value)
    {
        $this->attributes['applicant_email'] = $value;
    }

    public function getPhoneAttribute()
    {
        return $this->attributes['applicant_phone'] ?? null;
    }

    public function setPhoneAttribute($value)
    {
        $this->attributes['applicant_phone'] = $value;
    }

    public function getAppliedCurrencyAttribute()
    {
        return $this->attributes['currency'] ?? 'USD';
    }

    public function setAppliedCurrencyAttribute($value)
    {
        $this->attributes['currency'] = $value;
    }

    public function getAppliedPlanPriceAttribute()
    {
        return (float) ($this->attributes['applied_base_price'] ?? 0.00);
    }

    public function setAppliedPlanPriceAttribute($value)
    {
        $this->attributes['applied_base_price'] = $value;
    }

    public function getAppliedRegistrationFeeAttribute()
    {
        return (float) ($this->attributes['applied_reg_fee'] ?? 0.00);
    }

    public function setAppliedRegistrationFeeAttribute($value)
    {
        $this->attributes['applied_reg_fee'] = $value;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function stateRecord(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function cityRecord(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function economicCategory(): BelongsTo
    {
        return $this->belongsTo(EconomicCategory::class, 'economic_category_id');
    }

    public function formVersion(): BelongsTo
    {
        return $this->belongsTo(MembershipFormVersion::class, 'form_version_id');
    }

    public function submission(): HasOne
    {
        return $this->hasOne(MembershipFormSubmission::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(MembershipDocument::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(MembershipPayment::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(MembershipInvoice::class);
    }

    public function membership(): HasOne
    {
        return $this->hasOne(Membership::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(MembershipStatusHistory::class);
    }

    public function membershipPlan(): BelongsTo
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function formSubmissions(): HasMany
    {
        return $this->hasMany(MembershipFormSubmission::class);
    }

    /**
     * Transition application to a new status and record in history.
     */
    public function transitionStatus(string $newStatus, ?string $remarks = null, ?int $userId = null): void
    {
        $oldStatus = $this->status;
        $this->update(['status' => $newStatus]);

        MembershipStatusHistory::create([
            'membership_application_id' => $this->id,
            'changed_by' => $userId ?: (auth()->check() ? auth()->id() : null),
            'from_status' => $oldStatus,
            'to_status' => $newStatus,
            'comment' => $remarks,
        ]);
    }

    /**
     * Generate unique application number (e.g. IASSW-2026-00001).
     */
    public static function generateNumber(): string
    {
        $year = date('Y');
        $last = self::whereYear('created_at', $year)->orderBy('id', 'desc')->first();
        $seq = $last ? ($last->id + 1) : 1;
        return sprintf('IASSW-%s-%05d', $year, $seq);
    }
}
