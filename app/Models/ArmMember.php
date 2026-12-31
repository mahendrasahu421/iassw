<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArmMember extends Model
{
    protected $table = 'iassw_arm_members';
    protected $primaryKey = 'arm_member_id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'arm_user_id',
        'arm_user_login',
        'arm_user_pass',
        'arm_user_nicename',
        'arm_user_email',
        'arm_user_url',
        'arm_user_registered',
        'arm_user_activation_key',
        'arm_user_status',
        'arm_display_name',
        'arm_user_type',
        'arm_primary_status',
        'arm_secondary_status',
        'arm_user_plan_ids',
        'arm_user_suspended_plan_ids',
        'country_id',
        'state_id',
        'city_id',
        'is_paid',
        'is_lifetime',
        'latest_plan_id',
        'membership_started_at',
        'membership_expires_at',
        'last_paid_amount',
        'last_payment_at',
        'membership_number',
        'institution_name',
        'bulk_discount_percent',
    ];

    protected $casts = [
        'arm_user_registered'   => 'datetime',
        'is_paid'               => 'boolean',
        'is_lifetime'           => 'boolean',
        'membership_started_at' => 'datetime',
        'membership_expires_at' => 'datetime',
        'last_payment_at'       => 'datetime',
        'last_paid_amount'      => 'decimal:2',
    ];

    /**
     * Unserialize assigned plan IDs.
     */
    public function getPlanIdsAttribute(): array
    {
        $raw = $this->arm_user_plan_ids;
        if (empty($raw)) {
            return [];
        }
        if (is_array($raw)) {
            return $raw;
        }
        $un = @unserialize($raw);
        if (is_array($un)) {
            return array_map('intval', $un);
        }
        if (is_numeric($raw)) {
            return [(int) $raw];
        }
        return [];
    }

    /**
     * Effective plan IDs (falls back to latest_plan_id for expired paid members whose arm_user_plan_ids was cleared).
     */
    public function getEffectivePlanIdsAttribute(): array
    {
        $ids = $this->plan_ids;
        if (empty($ids) && !empty($this->latest_plan_id)) {
            return [(int) $this->latest_plan_id];
        }
        return $ids;
    }

    /**
     * Computed membership lifecycle state:
     * lifetime | expiring_soon (<= 7 days) | active | expired | free
     */
    public function getMembershipStateAttribute(): string
    {
        if (!$this->is_paid) {
            return 'free';
        }
        if ($this->is_lifetime) {
            return 'lifetime';
        }
        if (!$this->membership_expires_at) {
            return 'expired';
        }
        $now = now();
        if ($this->membership_expires_at->lt($now)) {
            return 'expired';
        }
        if ($this->membership_expires_at->lte($now->copy()->addDays(7))) {
            return 'expiring_soon';
        }
        return 'active';
    }

    /**
     * Signed integer days until expiry (negative if already expired, null if lifetime or unpaid).
     */
    public function getDaysUntilExpiryAttribute(): ?int
    {
        if (!$this->is_paid || $this->is_lifetime || !$this->membership_expires_at) {
            return null;
        }
        return (int) now()->startOfDay()->diffInDays($this->membership_expires_at->copy()->startOfDay(), false);
    }

    /**
     * Status Label helper.
     */
    public function getStatusLabelAttribute(): string
    {
        if ((int) $this->arm_primary_status === 4) {
            return 'Suspended';
        }
        if ((int) $this->arm_primary_status === 2) {
            return 'Inactive';
        }
        if ($this->is_paid) {
            return match ($this->membership_state) {
                'lifetime'      => 'Lifetime Active',
                'expiring_soon' => 'Expiring Soon',
                'expired'       => 'Expired',
                default         => 'Active (Paid)',
            };
        }

        return match ((int) $this->arm_primary_status) {
            1 => 'Active (Free)',
            3 => 'Expired / Pending',
            default => 'Free Subscriber',
        };
    }

    /**
     * Status Badge CSS Class helper.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        if ((int) $this->arm_primary_status === 4) {
            return 'bg-danger-subtle text-danger border-danger-subtle';
        }
        if ((int) $this->arm_primary_status === 2) {
            return 'bg-secondary-subtle text-secondary border-secondary-subtle';
        }
        if ($this->is_paid) {
            return match ($this->membership_state) {
                'lifetime'      => 'bg-primary-subtle text-primary border-primary-subtle',
                'expiring_soon' => 'bg-warning-subtle text-warning-emphasis border-warning',
                'expired'       => 'bg-danger-subtle text-danger border-danger-subtle',
                default         => 'bg-success-subtle text-success border-success-subtle',
            };
        }

        return match ((int) $this->arm_primary_status) {
            1 => 'bg-light text-secondary border',
            3 => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
            default => 'bg-light text-muted border',
        };
    }

    /**
     * Formatted registration date.
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->arm_user_registered
            ? Carbon::parse($this->arm_user_registered)->format('d/m/y')
            : '—';
    }

    /**
     * Associated payment logs.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(ArmPaymentLog::class, 'arm_user_id', 'arm_user_id')
                    ->orderByDesc('arm_created_date');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function latestPlan(): BelongsTo
    {
        return $this->belongsTo(ArmSubscriptionPlan::class, 'latest_plan_id', 'arm_subscription_plan_id');
    }

    /**
     * Scopes
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('arm_primary_status', 1);
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('is_paid', true);
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->where('is_paid', false);
    }

    public function scopeLifetime(Builder $query): Builder
    {
        return $query->where('is_paid', true)->where('is_lifetime', true);
    }

    public function scopeActivePaid(Builder $query): Builder
    {
        return $query->where('is_paid', true)->where(function ($w) {
            $w->where('is_lifetime', true)
              ->orWhere('membership_expires_at', '>=', now());
        });
    }

    public function scopeExpiringWithinDays(Builder $query, int $days = 7): Builder
    {
        return $query->where('is_paid', true)
            ->where('is_lifetime', false)
            ->whereNotNull('membership_expires_at')
            ->whereBetween('membership_expires_at', [now(), now()->addDays($days)]);
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('is_paid', true)
            ->where('is_lifetime', false)
            ->where(function ($w) {
                $w->whereNull('membership_expires_at')
                  ->orWhere('membership_expires_at', '<', now());
            });
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($w) use ($term) {
            if (is_numeric($term)) {
                $w->where('arm_member_id', (int) $term)
                  ->orWhere('arm_user_id', (int) $term);
            }
            $w->orWhere('arm_display_name', 'like', "%{$term}%")
              ->orWhere('arm_user_email', 'like', "%{$term}%")
              ->orWhere('arm_user_login', 'like', "%{$term}%");
        });
    }
}
