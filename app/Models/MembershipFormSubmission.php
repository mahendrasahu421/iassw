<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipFormSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_application_id',
        'membership_form_id',
        'form_version_id',
        'ip_address',
        'user_agent',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(MembershipApplication::class, 'membership_application_id');
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(MembershipForm::class, 'membership_form_id');
    }

    public function formVersion(): BelongsTo
    {
        return $this->belongsTo(MembershipFormVersion::class, 'form_version_id');
    }

    public function values(): HasMany
    {
        return $this->hasMany(MembershipSubmissionValue::class, 'form_submission_id');
    }

    /**
     * Get values keyed by field_key.
     */
    public function getMappedValues(): array
    {
        return $this->values->pluck('field_value', 'field_key')->toArray();
    }
}
