<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArmPaymentLog extends Model
{
    protected $table = 'iassw_arm_payment_log';
    protected $primaryKey = 'arm_log_id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'arm_user_id',
        'arm_plan_id',
        'arm_payment_gateway',
        'arm_payment_type',
        'arm_token',
        'arm_payer_email',
        'arm_transaction_id',
        'arm_amount',
        'arm_currency',
        'arm_transaction_status',
        'arm_payment_date',
        'arm_created_date',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(ArmMember::class, 'arm_user_id', 'arm_user_id');
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(ArmSubscriptionPlan::class, 'arm_plan_id', 'arm_subscription_plan_id');
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->arm_created_date
            ? Carbon::parse($this->arm_created_date)->format('d/m/y h:i A')
            : '—';
    }
}
