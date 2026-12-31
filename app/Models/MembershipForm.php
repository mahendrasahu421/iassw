<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MembershipForm extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('name', 'asc');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(MembershipFormVersion::class)->orderBy('version_number', 'desc');
    }

    public function publishedVersion(): HasOne
    {
        return $this->hasOne(MembershipFormVersion::class)
            ->where('status', 'published')
            ->orderByDesc('version_number');
    }

    public function activeVersion(): HasOne
    {
        return $this->publishedVersion();
    }

    public function latestDraftVersion(): HasOne
    {
        return $this->hasOne(MembershipFormVersion::class)
            ->where('status', 'draft')
            ->orderByDesc('version_number');
    }

    public function draftVersion(): HasOne
    {
        return $this->latestDraftVersion();
    }

    public function latestVersion(): HasOne
    {
        return $this->hasOne(MembershipFormVersion::class)
            ->orderByDesc('version_number');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function planAssignments(): HasMany
    {
        return $this->hasMany(MembershipPlanForm::class);
    }

    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(MembershipPlan::class, 'membership_plan_forms')
            ->withPivot('country_id', 'is_mandatory', 'sort_order')
            ->withTimestamps();
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(MembershipFormSubmission::class, 'membership_form_id');
    }
}
