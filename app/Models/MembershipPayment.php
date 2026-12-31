<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MembershipPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_application_id',
        'user_id',
        'payment_gateway_id',
        'gateway_name',
        'transaction_id',
        'gateway_order_id',
        'amount',
        'currency',
        'status',
        'payment_method_details',
        'gateway_response',
        'webhook_verified',
        'paid_at',
    ];

    protected $casts = [
        'amount'                 => 'decimal:2',
        'payment_method_details' => 'array',
        'gateway_response'       => 'array',
        'webhook_verified'       => 'boolean',
        'paid_at'                => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(MembershipApplication::class, 'membership_application_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class, 'payment_gateway_id');
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(MembershipInvoice::class, 'membership_payment_id');
    }
}
